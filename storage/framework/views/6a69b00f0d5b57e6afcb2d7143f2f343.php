<?php $__env->startSection('title', 'বুক স্টোর | ' . \App\Support\Storefront::site()['name']); ?>
<?php $__env->startSection('html_lang', 'bn'); ?>
<?php $__env->startSection('body_class', 'gos-home'); ?>

<?php $__env->startPush('css'); ?>
<style>
    /* Category shortcuts under the hero: jump to that part of the page */
    .store-jump { display: flex; flex-wrap: wrap; gap: 10px; padding-top: 32px; }
    .store-jump a { padding: 8px 18px; border: 1px solid var(--gos-border, #dde3e8); border-radius: 30px; color: var(--gos-navy, #00365f); font-weight: 500; text-decoration: none; transition: border-color .2s ease, background-color .2s ease; }
    .store-jump a:hover { border-color: var(--gos-navy, #00365f); background: var(--gos-sky, #e6eff6); }
    .store-group { scroll-margin-top: 90px; }
    .store-books-anchor { scroll-margin-top: 90px; }
    /* Category headings on this page: plain black text, no coloured bar */
    .store-group .class-section__title { padding: 0; color: #000; background: none; border-radius: 0; font-weight: 600; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => [['label' => 'বুক স্টোর', 'en' => 'Book Store']],'title' => 'বুক স্টোর','titleEn' => 'Book Store','photoSrc' => 'frontend/gos/images/hero-photo-store.webp','photoWidth' => '1200','photoHeight' => '606','text' => 'আপনার পছন্দের বই খুঁজে নিন, বিস্তারিত দেখে সহজেই অর্ডার করুন। আপনার শেখার যাত্রায় প্রয়োজনীয় বই এখন হাতের নাগালে।','textEn' => 'Find the books you like, see the details and order with ease. The books you need for your learning journey are now within reach.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'বুক স্টোর', 'en' => 'Book Store']]),'title' => 'বুক স্টোর','title-en' => 'Book Store','photo-src' => 'frontend/gos/images/hero-photo-store.webp','photo-width' => '1200','photo-height' => '606','text' => 'আপনার পছন্দের বই খুঁজে নিন, বিস্তারিত দেখে সহজেই অর্ডার করুন। আপনার শেখার যাত্রায় প্রয়োজনীয় বই এখন হাতের নাগালে।','text-en' => 'Find the books you like, see the details and order with ease. The books you need for your learning journey are now within reach.']); ?>
    <?php if($groups->isNotEmpty()): ?>
        <a class="hero-section__button store-hero__button" href="#store-books">
            <span data-i18n="storeSeeBooks" data-i18n-en="See the books">বইগুলো দেখুন</span>
            <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
        </a>
    <?php endif; ?>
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


<?php ($storeAds = \App\Support\Storefront::storeAds()); ?>
<?php if($storeAds['top']): ?>
    <section class="home-ad home-ad--hero" aria-label="বিজ্ঞাপন">
        <div class="container"><?php echo $__env->make('frontend.partials.ad-box', ['code' => $storeAds['top']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    </section>
<?php endif; ?>

<?php if($groups->isEmpty()): ?>
    <section class="class-section">
        <div class="container">
            <p class="class-section__empty">শীঘ্রই বই যুক্ত করা হবে।</p>
        </div>
    </section>
<?php else: ?>
    <div id="store-books" class="store-books-anchor"></div>
    <?php if($groups->count() > 1): ?>
        <div class="container">
            <nav class="store-jump" aria-label="ক্যাটাগরি">
                <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="#store-<?php echo e($g['category']->slug ?? 'others'); ?>"><?php echo e($g['category']->name ?? 'অন্যান্য বই'); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>
    <?php endif; ?>

    
    <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gi => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($id = 'store-' . ($g['category']->slug ?? 'others')); ?>
        <?php if($storeAds['between'] && \App\Support\Storefront::storeAdBefore($g['category']->name ?? null)): ?>
            <section class="home-ad" aria-label="বিজ্ঞাপন">
                <div class="container"><?php echo $__env->make('frontend.partials.ad-box', ['code' => $storeAds['between']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            </section>
        <?php endif; ?>
        <section class="class-section store-group" id="<?php echo e($id); ?>" aria-labelledby="<?php echo e($id); ?>-title">
            <div class="container">
                <header class="class-section__header">
                    <h2 class="class-section__title" id="<?php echo e($id); ?>-title"><?php echo e($g['category']->name ?? 'অন্যান্য বই'); ?></h2>
                    
                    <div class="class-section__controls">
                        <button class="class-section__arrow class-section__arrow--previous" type="button" aria-label="আগের বই">
                            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button class="class-section__arrow class-section__arrow--next" type="button" aria-label="পরের বই">
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </header>
                <ul class="class-section__track">
                    <?php $__currentLoopData = $g['books']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="class-section__slide"><?php echo $__env->make('frontend.partials.book-card', ['book' => $book, 'i' => $gi], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/store.blade.php ENDPATH**/ ?>