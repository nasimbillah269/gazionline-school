<?php
    $panel        = 'profile';
    $panelTitle   = 'প্রোফাইল';
    $panelTitleEn = 'Profile';
    $panelText    = 'তোমার নাম, মোবাইল নম্বর আর ইমেইল আপডেট করো।';
    $panelTextEn  = 'Update your name, mobile number and email.';
?>

<?php $__env->startSection('title', 'Profile | ' . \App\Support\Storefront::site()['name']); ?>

<?php $__env->startSection('panel'); ?>
    <form class="dash-form" method="post" action="<?php echo e(route('customer.profile.post')); ?>">
        <?php echo csrf_field(); ?>
        <div class="dash-form__row">
            <div>
                <label for="pName" data-i18n="fullName">পূর্ণ নাম</label>
                <input type="text" id="pName" name="name" value="<?php echo e(old('name', $user->name)); ?>" required maxlength="100" autocomplete="name" class="<?php $__errorArgs = ['name', 'profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['name', 'profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="dash-form__error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label for="pMobile" data-i18n="mobile">মোবাইল নম্বর</label>
                <input type="tel" id="pMobile" name="mobile" value="<?php echo e(old('mobile', $user->mobile)); ?>" required autocomplete="tel" placeholder="01XXXXXXXXX" class="<?php $__errorArgs = ['mobile', 'profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['mobile', 'profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="dash-form__error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <label for="pEmail" data-i18n="email">ইমেইল</label>
        <input type="email" id="pEmail" name="email" value="<?php echo e(old('email', $user->email)); ?>" required autocomplete="email" class="<?php $__errorArgs = ['email', 'profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <?php $__errorArgs = ['email', 'profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="dash-form__error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="pAddress" data-i18n="fieldAddress">ঠিকানা (ঐচ্ছিক)</label>
        <textarea id="pAddress" name="address_line1" rows="3" maxlength="500" autocomplete="street-address"><?php echo e(old('address_line1', $user->address_line1)); ?></textarea>
        <?php $__errorArgs = ['address_line1', 'profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="dash-form__error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <button type="submit" class="gos-button"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span data-i18n="saveProfile">সেভ করো</span></button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/account/profile.blade.php ENDPATH**/ ?>