
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'crumbs'  => [],
    'title'   => '',
    'titleEn' => null,
    'text'    => null,
    'textEn'  => null,
    'badge'   => null,
    'badgeEn' => null,
    'facts'   => [],
    'photo'   => true,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'crumbs'  => [],
    'title'   => '',
    'titleEn' => null,
    'text'    => null,
    'textEn'  => null,
    'badge'   => null,
    'badgeEn' => null,
    'facts'   => [],
    'photo'   => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section <?php echo e($attributes->merge(['class' => 'page-hero-gos'])); ?>>
    <div class="container">
        <div class="row align-items-center">
            <div class="<?php echo e($photo ? 'col-lg-8' : 'col-12'); ?>">
                <div class="page-hero-gos__text">
                    <nav class="page-hero-gos__breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo e(route('index')); ?>" data-i18n="crumbHome">হোম</a>
                        <?php $__currentLoopData = $crumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            <?php if(!empty($crumb['url']) && !$loop->last): ?>
                                <a href="<?php echo e($crumb['url']); ?>" <?php if(!empty($crumb['en'])): ?> data-i18n="crumb" data-i18n-en="<?php echo e($crumb['en']); ?>" <?php endif; ?>><?php echo e($crumb['label']); ?></a>
                            <?php else: ?>
                                <span aria-current="page" <?php if(!empty($crumb['en'])): ?> data-i18n="crumb" data-i18n-en="<?php echo e($crumb['en']); ?>" <?php endif; ?>><?php echo e($crumb['label']); ?></span>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </nav>

                    <?php if($badge): ?>
                        <span class="page-hero-gos__badge" <?php if($badgeEn): ?> data-i18n="badge" data-i18n-en="<?php echo e($badgeEn); ?>" <?php endif; ?>><?php echo e($badge); ?></span>
                    <?php endif; ?>
                    <h1 class="page-hero-gos__title" <?php if($titleEn): ?> data-i18n="pageTitle" data-i18n-en="<?php echo e($titleEn); ?>" <?php endif; ?>><?php echo e($title); ?></h1>
                    <?php if($text): ?>
                        <p class="page-hero-gos__body" <?php if($textEn): ?> data-i18n="pageText" data-i18n-en="<?php echo e($textEn); ?>" <?php endif; ?>><?php echo e($text); ?></p>
                    <?php endif; ?>

                    <?php if($facts): ?>
                        <ul class="page-hero-gos__facts">
                            <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $fact]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><i class="fa-solid <?php echo e($icon); ?>" aria-hidden="true"></i><?php echo e($fact); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>

                    <?php echo e($slot); ?>

                </div>
            </div>
            <?php if($photo): ?>
                <div class="col-lg-4 align-self-end d-none d-lg-block">
                    <figure class="page-hero-gos__photo">
                        <img src="<?php echo e(asset('frontend/gos/images/hero-photo-cutout.webp')); ?>" width="434" height="337" alt="" loading="eager">
                    </figure>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/components/gos/page-hero.blade.php ENDPATH**/ ?>