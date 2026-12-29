<?php
    $site = \App\Support\Storefront::site();
    $tel  = \App\Support\Storefront::tel();
    // Ad banner above the footer; null when it is off or has no image
    $footerAd = \App\Support\Storefront::footerAd();
    $footerLogo = general()->footer_logo ? assetPath(general()->footer_logo) : general()->logo();
    $footerMenu = \App\Support\Storefront::menu('Header Menus');
    $footerClasses = \App\Support\Storefront::categories()->where('courses_count', '>', 0)->take(6);
    $socialIcons = ['facebook' => 'fa-facebook-f', 'youtube' => 'fa-youtube', 'linkedin' => 'fa-linkedin-in', 'instagram' => 'fa-instagram', 'twitter' => 'fa-x-twitter'];
    $year = date('Y');
    // Google Play link of the mobile app; while empty the badge is shown without a link
    $playStoreUrl = '';
    $banglaYear = strtr($year, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
?>
<?php if($footerAd): ?>
    
    <section class="footer-ad <?php echo e($footerAd['type'] === 'code' ? 'footer-ad--code' : ''); ?>" aria-label="বিজ্ঞাপন">
        <div class="container">
            <?php if($footerAd['type'] === 'code'): ?>
                
                <div class="footer-ad__box">
                    <span class="footer-ad__label">বিজ্ঞাপন</span>
                    <div class="footer-ad__slot">
                        <span class="footer-ad__placeholder" aria-hidden="true"><i class="fa-solid fa-rectangle-ad"></i> বিজ্ঞাপনের জায়গা</span>
                        <?php echo $footerAd['code']; ?>

                    </div>
                </div>
            <?php else: ?>
            <?php if($footerAd['link']): ?><a class="footer-ad__link" href="<?php echo e($footerAd['link']); ?>" <?php if($footerAd['new_tab']): ?> target="_blank" rel="noopener sponsored" <?php endif; ?>><?php endif; ?>
                <picture>
                    <?php if($footerAd['image_mobile']): ?><source media="(max-width: 767.98px)" srcset="<?php echo e(asset($footerAd['image_mobile'])); ?>"><?php endif; ?>
                    <img class="footer-ad__image" src="<?php echo e(asset($footerAd['image'])); ?>" alt="<?php echo e($footerAd['alt'] ?: 'বিজ্ঞাপন'); ?>" loading="lazy" decoding="async">
                </picture>
            <?php if($footerAd['link']): ?></a><?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
<footer class="gos-footer" id="contact">
    <div class="container">
        <div class="gos-footer__main">

            
            <div class="gos-footer__brand">
                <a class="gos-footer__logo-link" href="<?php echo e(route('index')); ?>">
                    <img class="gos-footer__logo" src="<?php echo e(asset($footerLogo)); ?>" width="217" height="95" alt="<?php echo e($site['name']); ?>">
                </a>
                <p class="gos-footer__text" data-i18n="footerText" data-i18n-en="Download our mobile app">আমাদের মোবাইল অ্যাপ ডাউনলোড করো</p>
                <?php if($playStoreUrl): ?>
                    <a class="gos-footer__app" href="<?php echo e($playStoreUrl); ?>" target="_blank" rel="noopener" aria-label="Get it on Google Play">
                        <img src="<?php echo e(asset('frontend/gos/images/google-play.svg')); ?>" width="160" height="49" alt="Get it on Google Play" loading="lazy">
                    </a>
                <?php else: ?>
                    <span class="gos-footer__app">
                        <img src="<?php echo e(asset('frontend/gos/images/google-play.svg')); ?>" width="160" height="49" alt="Google Play" loading="lazy">
                    </span>
                <?php endif; ?>
            </div>

            
            <div>
                <h2 class="gos-footer__title" data-i18n="footerMenu">মেনু</h2>
                <ul class="gos-footer__list">
                    <?php $__empty_1 = true; $__currentLoopData = $footerMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li><a href="<?php echo e($item['url']); ?>" <?php if($item['target']): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo e($item['label']); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li><a href="<?php echo e(route('index')); ?>" data-i18n="menuHome" data-i18n-en="Home">হোম</a></li>
                        <li><a href="<?php echo e(route('courses.index')); ?>" data-i18n="allCourses">সকল কোর্স</a></li>
                        <li><a href="<?php echo e(route('courses.free')); ?>" data-i18n="freeCourses">ফ্রি কোর্স</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            
            <div>
                <h2 class="gos-footer__title" data-i18n="footerClasses">শ্রেণি</h2>
                <ul class="gos-footer__list">
                    <?php $__currentLoopData = $footerClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e(request()->routeIs('index') ? '#class-' . $cat->slug : route('courses.category', $cat->slug)); ?>"><?php echo e($cat->name); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            
            <div class="gos-footer__links">
                <h2 class="gos-footer__title" data-i18n="footerCourses" data-i18n-en="Courses &amp; Account">কোর্স ও অ্যাকাউন্ট</h2>
                <ul class="gos-footer__list">
                    <li><a href="<?php echo e(route('courses.index')); ?>" data-i18n="allCourses">সকল কোর্স</a></li>
                    <li><a href="<?php echo e(route('courses.free')); ?>" data-i18n="freeCourses">ফ্রি কোর্স</a></li>
                    <li><a href="<?php echo e(route('cart')); ?>" data-i18n="myCart">আমার কার্ট</a></li>
                    <li><a href="<?php echo e(route('customer.login')); ?>" data-i18n="myCourses">আমার কোর্স</a></li>
                    <?php if(auth()->guard()->guest()): ?><li><a href="<?php echo e(route('customer.register')); ?>" data-i18n="register">রেজিস্ট্রেশন</a></li><?php endif; ?>
                </ul>
            </div>

            
            <div class="gos-footer__contact">
                <h2 class="gos-footer__title" data-i18n="footerContact" data-i18n-en="Contact">যোগাযোগ</h2>
                <?php if($site['phone']): ?>
                    <a class="gos-footer__contact-link" href="tel:<?php echo e($tel); ?>">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span>
                            <span class="gos-footer__contact-label" data-i18n="footerPhone">মোবাইল নম্বর</span>
                            <span class="gos-footer__contact-value"><?php echo e($site['phone']); ?></span>
                        </span>
                    </a>
                <?php endif; ?>
                <?php if($site['email']): ?>
                    <a class="gos-footer__contact-link" href="mailto:<?php echo e($site['email']); ?>">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span>
                            <span class="gos-footer__contact-label" data-i18n="footerEmail">ইমেইল</span>
                            <span class="gos-footer__contact-value"><?php echo e($site['email']); ?></span>
                        </span>
                    </a>
                <?php endif; ?>
                
                <?php if($site['social_icons']): ?>
                    <div class="gos-footer__social">
                        <?php $__currentLoopData = $site['social_icons']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $net => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($link): ?>
                                <a href="<?php echo e($link); ?>" class="gos-footer__social--<?php echo e($net); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($net === 'twitter' ? 'X (Twitter)' : ucfirst($net)); ?>"><i class="fa-brands <?php echo e($socialIcons[$net] ?? 'fa-' . $net); ?>" aria-hidden="true"></i></a>
                            <?php else: ?>
                                <span class="gos-footer__social--<?php echo e($net); ?>" title="<?php echo e($net === 'twitter' ? 'X (Twitter)' : ucfirst($net)); ?>"><i class="fa-brands <?php echo e($socialIcons[$net] ?? 'fa-' . $net); ?>" aria-hidden="true"></i></span>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="gos-footer__bottom">
        <div class="container gos-footer__bottom-inner">
            <p class="gos-footer__copyright" data-i18n="copyright" data-i18n-en="© <?php echo e($year); ?> <?php echo e($site['name']); ?>. All rights reserved.">© <?php echo e($banglaYear); ?> গাজী অনলাইন স্কুল। সর্বস্বত্ব সংরক্ষিত।</p>
            <div class="gos-footer__bottom-links">
                <a href="<?php echo e(url('privacy-policy')); ?>" data-i18n="footerPrivacy">গোপনীয়তা নীতি</a>
                <a href="<?php echo e(url('terms-and-conditions')); ?>" data-i18n="footerTerms">শর্তাবলি</a>
                <a href="<?php echo e(url('refund-and-return-policy')); ?>" data-i18n="footerRefund">রিফান্ড নীতি</a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/partials/footer.blade.php ENDPATH**/ ?>