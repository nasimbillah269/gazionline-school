<?php
    $site = \App\Support\Storefront::site();
    $tel  = \App\Support\Storefront::tel();
    $socialIcons = ['facebook' => 'fa-facebook-f', 'youtube' => 'fa-youtube', 'linkedin' => 'fa-linkedin-in', 'instagram' => 'fa-instagram'];
    $footerLogo = general()->footer_logo ? assetPath(general()->footer_logo) : general()->logo();
    $footerMenu = \App\Support\Storefront::menu('Header Menus');
    $footerClasses = \App\Support\Storefront::categories()->where('courses_count', '>', 0)->take(6);
    $year = date('Y');
    $banglaYear = strtr($year, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
?>
<footer class="gos-footer" id="contact">
    <div class="container">
        <div class="gos-footer__main">

            
            <div class="gos-footer__brand">
                <a class="gos-footer__logo-link" href="<?php echo e(route('index')); ?>">
                    <img class="gos-footer__logo" src="<?php echo e(asset($footerLogo)); ?>" width="217" height="95" alt="<?php echo e($site['name']); ?>">
                </a>
                <p class="gos-footer__text" data-i18n="footerText">তোমার লক্ষ্য যেটিই হোক, প্রস্তুতির সঠিক সঙ্গী হতে পারে Gazi Online School.</p>
                <?php if($site['social']): ?>
                    <div class="gos-footer__social">
                        <?php $__currentLoopData = $site['social']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $net => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e($link); ?>" class="gos-footer__social--<?php echo e($net); ?>" target="_blank" rel="noopener" aria-label="<?php echo e(ucfirst($net)); ?>"><i class="fa-brands <?php echo e($socialIcons[$net]); ?>" aria-hidden="true"></i></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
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
                <h2 class="gos-footer__title" data-i18n="footerCourses">কোর্স</h2>
                <ul class="gos-footer__list">
                    <li><a href="<?php echo e(route('courses.index')); ?>" data-i18n="allCourses">সকল কোর্স</a></li>
                    <li><a href="<?php echo e(route('courses.free')); ?>" data-i18n="freeCourses">ফ্রি কোর্স</a></li>
                    <li><a href="<?php echo e(route('cart')); ?>" data-i18n="myCart">আমার কার্ট</a></li>
                    <li><a href="<?php echo e(route('customer.login')); ?>" data-i18n="myCourses">আমার কোর্স</a></li>
                    <?php if(auth()->guard()->guest()): ?><li><a href="<?php echo e(route('customer.register')); ?>" data-i18n="register">রেজিস্ট্রেশন</a></li><?php endif; ?>
                </ul>
            </div>

            
            <div class="gos-footer__contact">
                <h2 class="gos-footer__title" data-i18n="footerContact">আমাদের যোগাযোগ মাধ্যম</h2>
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
            </div>
        </div>
    </div>

    <div class="gos-footer__bottom">
        <div class="container gos-footer__bottom-inner">
            <p class="gos-footer__copyright" data-i18n="copyright" data-i18n-en="© <?php echo e($year); ?> <?php echo e($site['name']); ?>. All rights reserved.">© <?php echo e($banglaYear); ?> <?php echo e($site['name']); ?>। সর্বস্বত্ব সংরক্ষিত।</p>
            <div class="gos-footer__bottom-links">
                <a href="<?php echo e(url('privacy-policy')); ?>" data-i18n="footerPrivacy">গোপনীয়তা নীতি</a>
                <a href="<?php echo e(url('terms-and-conditions')); ?>" data-i18n="footerTerms">শর্তাবলি</a>
                <a href="<?php echo e(url('refund-and-return-policy')); ?>" data-i18n="footerRefund">রিফান্ড নীতি</a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/partials/footer.blade.php ENDPATH**/ ?>