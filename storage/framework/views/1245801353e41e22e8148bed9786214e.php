<?php $__env->startSection('title', 'Student Login | ' . \App\Support\Storefront::site()['name']); ?>
<?php $__env->startSection('html_lang', 'bn'); ?>
<?php $__env->startSection('body_class', 'gos-home'); ?>
<?php $__env->startPush('css'); ?><meta name="robots" content="noindex, nofollow"><?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => [['label' => 'লগইন', 'en' => 'Login']],'title' => 'শিক্ষার্থী লগইন','titleEn' => 'Student login','text' => 'লগইন করে তোমার কেনা কোর্স ও সব ক্লাসের ভিডিও দেখো।','textEn' => 'Log in to see the courses you bought and watch all your classes.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'লগইন', 'en' => 'Login']]),'title' => 'শিক্ষার্থী লগইন','title-en' => 'Student login','text' => 'লগইন করে তোমার কেনা কোর্স ও সব ক্লাসের ভিডিও দেখো।','text-en' => 'Log in to see the courses you bought and watch all your classes.']); ?>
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
                <a class="is-active" href="<?php echo e(route('customer.login')); ?>" aria-current="page" data-i18n="login">লগইন</a>
                <a href="<?php echo e(route('customer.register')); ?>" data-i18n="register">রেজিস্ট্রেশন</a>
            </div>

            <form class="auth__form" method="post" action="<?php echo e(route('customer.login.post')); ?>" novalidate>
                <?php echo csrf_field(); ?>
                <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="auth__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <label for="loginId" data-i18n="loginId">মোবাইল নম্বর অথবা ইমেইল</label>
                <div class="auth__field">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <input type="text" id="loginId" name="login" value="<?php echo e(old('login')); ?>" placeholder="01XXXXXXXXX" required autocomplete="username" autofocus>
                </div>

                <label for="loginPass" data-i18n="password">পাসওয়ার্ড</label>
                <div class="auth__field">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                    <input type="password" id="loginPass" name="password" required autocomplete="current-password">
                    <button class="auth__eye" type="button" data-toggle-password="loginPass" aria-label="Show password"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="auth__hint auth__hint--error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <label class="auth__check">
                    <input type="checkbox" name="remember" value="1" checked>
                    <span data-i18n="remember">আমাকে লগইন রাখো</span>
                </label>

                <button class="gos-button auth__submit" type="submit">
                    <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><span data-i18n="login">লগইন</span>
                </button>
            </form>

            <div class="auth__foot">
                <p><span data-i18n="noAccount">অ্যাকাউন্ট নেই?</span> <a href="<?php echo e(route('customer.register')); ?>" data-i18n="registerNow">এখনই রেজিস্ট্রেশন করো</a></p>
                <p class="auth__small" data-i18n="forgotText">পাসওয়ার্ড ভুলে গেলে আমাদের সাথে যোগাযোগ করো, আমরা সাহায্য করব।</p>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/account/login.blade.php ENDPATH**/ ?>