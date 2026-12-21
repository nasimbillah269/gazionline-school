<?php
    $bn        = fn ($n) => \App\Support\GosText::banglaDigits($n);
    $firstName = \Illuminate\Support\Str::before(trim($user->name), ' ') ?: $user->name;
    $initial   = mb_strtoupper(mb_substr(trim($user->name) ?: 'S', 0, 1));
    $menu = [
        ['dashboard', 'customer.dashboard',     'fa-gauge-high',        'ড্যাশবোর্ড',        'navDashboard', null],
        ['courses',   'customer.courses',       'fa-book-open-reader',  'আমার কোর্স',        'navCourses',   $stats['enrolled'] + $stats['pending']],
        ['orders',    'customer.orders',        'fa-receipt',           'অর্ডার',             'navOrders',    $stats['orders']],
        ['profile',   'customer.profile',       'fa-user',              'প্রোফাইল',          'navProfile',   null],
        ['password',  'customer.password.edit', 'fa-key',               'পাসওয়ার্ড পরিবর্তন', 'navPassword',  null],
    ];
    $panelCrumbs = $panelCrumbs ?? [['label' => $panelTitle, 'en' => $panelTitleEn ?? null]];
    if (($panel ?? '') !== 'dashboard') {
        array_unshift($panelCrumbs, ['label' => 'ড্যাশবোর্ড', 'en' => 'Dashboard', 'url' => route('customer.dashboard')]);
    }
?>

<?php $__env->startSection('html_lang', 'bn'); ?>
<?php $__env->startSection('body_class', 'gos-home'); ?>
<?php $__env->startPush('css'); ?><meta name="robots" content="noindex, nofollow"><?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => $panelCrumbs,'title' => $panelTitle,'titleEn' => $panelTitleEn ?? null,'text' => $panelText ?? null,'textEn' => $panelTextEn ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($panelCrumbs),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($panelTitle),'title-en' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($panelTitleEn ?? null),'text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($panelText ?? null),'text-en' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($panelTextEn ?? null)]); ?>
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

<section class="dash">
    <div class="container">
        <div class="dash-layout">

            
            <aside class="dash-side" aria-label="Dashboard menu">
                <div class="dash-side__user">
                    <span class="dash-side__avatar" aria-hidden="true"><?php echo e($initial); ?></span>
                    <span class="dash-side__who">
                        <strong><?php echo e($user->name); ?></strong>
                        <small><?php echo e($user->mobile ?: $user->email); ?></small>
                    </span>
                </div>

                <nav class="dash-side__nav">
                    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $route, $icon, $label, $i18n, $count]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a class="dash-side__link <?php echo e(($panel ?? '') === $key ? 'is-active' : ''); ?>" href="<?php echo e(route($route)); ?>" <?php if(($panel ?? '') === $key): ?> aria-current="page" <?php endif; ?>>
                            <i class="fa-solid <?php echo e($icon); ?>" aria-hidden="true"></i>
                            <span data-i18n="<?php echo e($i18n); ?>"><?php echo e($label); ?></span>
                            <?php if($count): ?><span class="dash-side__count"><?php echo e($bn($count)); ?></span><?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <form method="post" action="<?php echo e(route('customer.logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dash-side__link dash-side__link--logout">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><span data-i18n="logout">লগ আউট</span>
                        </button>
                    </form>
                </nav>

                <a class="dash-side__more" href="<?php echo e(route('index')); ?>">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span data-i18n="browseSubjects">আরও বিষয় দেখো</span>
                </a>
            </aside>

            
            <div class="dash-main">
                <?php if(session('success')): ?>
                    <p class="dash-alert dash-alert--ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?php echo e(session('success')); ?></p>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <p class="dash-alert"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <?php echo e(session('error')); ?></p>
                <?php endif; ?>

                <?php echo $__env->yieldContent('panel'); ?>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\frontend\account\panel.blade.php ENDPATH**/ ?>