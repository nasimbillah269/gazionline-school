<?php $__env->startSection('title', 'Student Registration | ' . \App\Support\Storefront::site()['name']); ?>
<?php $__env->startSection('html_lang', 'bn'); ?>
<?php $__env->startSection('body_class', 'gos-home'); ?>
<?php $__env->startPush('css'); ?><meta name="robots" content="noindex, nofollow"><?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => [['label' => 'রেজিস্ট্রেশন', 'en' => 'Registration']],'title' => 'শিক্ষার্থী রেজিস্ট্রেশন','titleEn' => 'Student registration','text' => 'একটি অ্যাকাউন্ট খুলে পছন্দের কোর্সে ভর্তি হও। ভর্তির পর তোমার ড্যাশবোর্ড থেকে সব ক্লাস দেখতে পারবে।','textEn' => 'Create an account and enrol in the courses you want. After enrolling, watch every class from your dashboard.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'রেজিস্ট্রেশন', 'en' => 'Registration']]),'title' => 'শিক্ষার্থী রেজিস্ট্রেশন','title-en' => 'Student registration','text' => 'একটি অ্যাকাউন্ট খুলে পছন্দের কোর্সে ভর্তি হও। ভর্তির পর তোমার ড্যাশবোর্ড থেকে সব ক্লাস দেখতে পারবে।','text-en' => 'Create an account and enrol in the courses you want. After enrolling, watch every class from your dashboard.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7)): ?>
<?php $attributes = $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7; ?>
<?php unset($__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7)): ?>
<?php $component = $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7; ?>
<?php unset($__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7); ?>
<?php endif; ?>

<section class="auth">
    <div class="container">
        <div class="auth__card">
            <div class="auth__tabs">
                <a href="<?php echo e(route('customer.login')); ?>" data-i18n="login">লগইন</a>
                <a class="is-active" href="<?php echo e(route('customer.register')); ?>" aria-current="page" data-i18n="register">রেজিস্ট্রেশন</a>
            </div>

            <form class="auth__form" method="post" action="<?php echo e(route('customer.register.post')); ?>" novalidate>
                <?php echo csrf_field(); ?>
                <?php if($errors->any()): ?>
                    <p class="auth__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <span data-i18n="fixErrors">নিচের তথ্যগুলো ঠিক করে আবার চেষ্টা করো।</span></p>
                <?php endif; ?>

                <label for="regName" data-i18n="fullName">পূর্ণ নাম</label>
                <div class="auth__field <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <input type="text" id="regName" name="name" value="<?php echo e(old('name')); ?>" required maxlength="100" autocomplete="name" autofocus>
                </div>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="auth__hint auth__hint--error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <label for="regMobile" data-i18n="mobile">মোবাইল নম্বর</label>
                <div class="auth__field <?php $__errorArgs = ['mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <input type="tel" id="regMobile" name="mobile" value="<?php echo e(old('mobile')); ?>" placeholder="01XXXXXXXXX" required autocomplete="tel">
                </div>
                <?php $__errorArgs = ['mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="auth__hint auth__hint--error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <label for="regEmail" data-i18n="email">ইমেইল</label>
                <div class="auth__field <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <input type="email" id="regEmail" name="email" value="<?php echo e(old('email')); ?>" placeholder="example@gmail.com" required autocomplete="email">
                </div>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="auth__hint auth__hint--error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <label for="regPass" data-i18n="password">পাসওয়ার্ড</label>
                <div class="auth__field <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                    <input type="password" id="regPass" name="password" required minlength="6" autocomplete="new-password">
                    <button class="auth__eye" type="button" data-toggle-password="regPass" aria-label="Show password"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <small class="auth__hint auth__hint--error"><?php echo e($message); ?></small>
                <?php else: ?>
                    <small class="auth__hint" data-i18n="pwHint">কমপক্ষে ৬ অক্ষর</small>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <label for="regPass2" data-i18n="pwConfirm">পাসওয়ার্ড আবার লেখো</label>
                <div class="auth__field">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                    <input type="password" id="regPass2" name="password_confirmation" required autocomplete="new-password">
                </div>

                <button class="gos-button auth__submit" type="submit">
                    <i class="fa-solid fa-user-plus" aria-hidden="true"></i><span data-i18n="createAccount">অ্যাকাউন্ট তৈরি করো</span>
                </button>
            </form>

            <div class="auth__foot">
                <p><span data-i18n="haveAccount">আগে থেকেই অ্যাকাউন্ট আছে?</span> <a href="<?php echo e(route('customer.login')); ?>" data-i18n="loginNow">লগইন করো</a></p>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\frontend\account\register.blade.php ENDPATH**/ ?>