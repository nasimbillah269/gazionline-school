<?php
    $site = \App\Support\Storefront::site();
    $tel  = \App\Support\Storefront::tel();
    $student = auth()->check() && !auth()->user()->admin;
    $socialIcons = ['facebook' => 'fa-facebook-f', 'youtube' => 'fa-youtube', 'linkedin' => 'fa-linkedin-in', 'instagram' => 'fa-instagram', 'twitter' => 'fa-x-twitter'];

    // Header menu from Admin → Menus Setting ("Header Menus" location), with a sensible fallback
    $menu = \App\Support\Storefront::menu('Header Menus');
    if (!$menu) {
        $menu = [
            ['label' => 'হোম', 'en' => 'Home', 'url' => route('index'), 'target' => null, 'active' => request()->routeIs('index'), 'children' => []],
            ['label' => 'কোর্সসমূহ', 'en' => 'Courses', 'url' => route('courses.index'), 'target' => null, 'active' => request()->routeIs('courses.index', 'courses.category'), 'children' => []],
            ['label' => 'ফ্রি কোর্স', 'en' => 'Free Courses', 'url' => route('courses.free'), 'target' => null, 'active' => request()->routeIs('courses.free'), 'children' => []],
            ['label' => 'বুক স্টোর', 'en' => 'Book Store', 'url' => route('store'), 'target' => null, 'active' => request()->routeIs('store'), 'children' => []],
        ];
    }

    // English for the language switch (menu names are typed in Bangla in Admin)
    $menuEnglish = ['হোম' => 'Home', 'আমাদের সম্পর্কে' => 'About', 'ব্লগ' => 'Blog', 'যোগাযোগ' => 'Contact', 'কোর্সসমূহ' => 'Courses', 'ফ্রি কোর্স' => 'Free Courses', 'স্টোর' => 'Store', 'বুক স্টোর' => 'Book Store'];
    foreach ($menu as &$menuItem) {
        $menuItem['en'] = $menuItem['en'] ?? ($menuEnglish[$menuItem['label']] ?? null);
    }
    unset($menuItem);
?>
<header class="gos-header">

    
    <div class="site-topbar">
        <div class="container site-topbar__inner">
            <?php if($site['phone']): ?>
                <a class="site-topbar__phone" href="tel:<?php echo e($tel); ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i><?php echo e($site['phone']); ?></a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>
            <div class="site-topbar__actions">
                <?php if($site['social_icons']): ?>
                    <div class="site-topbar__social">
                        <?php $__currentLoopData = $site['social_icons']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $net => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($link): ?>
                                <a href="<?php echo e($link); ?>" class="site-topbar__social--<?php echo e($net); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($net === 'twitter' ? 'X (Twitter)' : ucfirst($net)); ?>"><i class="fa-brands <?php echo e($socialIcons[$net]); ?>" aria-hidden="true"></i></a>
                            <?php else: ?>
                                <span class="site-topbar__social--<?php echo e($net); ?>" title="<?php echo e($net === 'twitter' ? 'X (Twitter)' : ucfirst($net)); ?>"><i class="fa-brands <?php echo e($socialIcons[$net]); ?>" aria-hidden="true"></i></span>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <div class="language-switch" role="group" aria-label="Language">
                    <button class="language-switch__button is-active" type="button" data-language="bn" aria-pressed="true">বাংলা</button>
                    <button class="language-switch__button" type="button" data-language="en" aria-pressed="false">EN</button>
                </div>
            </div>
        </div>
    </div>

    
    <nav class="navbar navbar-expand-lg main-navigation" aria-label="Main">
        <div class="container">
            <a class="navbar-brand p-0" href="<?php echo e(route('index')); ?>">
                <img class="main-navigation__logo" src="<?php echo e(asset(general()->logo())); ?>" width="217" height="95" alt="<?php echo e($site['name']); ?>">
            </a>
            
            <img class="main-navigation__photo d-lg-none" src="<?php echo e(asset(\App\Support\Storefront::hero()['image'])); ?>" alt="" loading="lazy" decoding="async">
            <button class="navbar-toggler main-navigation__toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#main-menu" aria-controls="main-menu" aria-label="Menu">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
            <div class="offcanvas offcanvas-start main-navigation__panel" id="main-menu" tabindex="-1" aria-label="মেনু" data-i18n-label="menu">
                <div class="offcanvas-header main-navigation__panel-header">
                    <img class="main-navigation__logo" src="<?php echo e(asset(general()->logo())); ?>" width="217" height="95" alt="<?php echo e($site['name']); ?>">
                    <button class="main-navigation__close" type="button" data-bs-dismiss="offcanvas" aria-label="মেনু বন্ধ করুন" data-i18n-label="closeMenu">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="offcanvas-body align-items-lg-center flex-grow-1" data-lenis-prevent>
                    <ul class="navbar-nav mx-auto main-navigation__menu">
                        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($item['children']): ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle <?php echo e($item['active'] ? 'active' : ''); ?>" href="<?php echo e($item['url']); ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo e($item['label']); ?></a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="<?php echo e($item['url']); ?>" <?php if($item['target']): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo e($item['label']); ?></a></li>
                                        <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><a class="dropdown-item <?php echo e($child['active'] ? 'active' : ''); ?>" href="<?php echo e($child['url']); ?>" <?php if($child['target']): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo e($child['label']); ?></a></li>
                                            <?php $__currentLoopData = $child['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><a class="dropdown-item ps-4" href="<?php echo e($g['url']); ?>" <?php if($g['target']): ?> target="_blank" rel="noopener" <?php endif; ?>><?php echo e($g['label']); ?></a></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e($item['active'] ? 'active' : ''); ?>" href="<?php echo e($item['url']); ?>"
                                       <?php if($item['active']): ?> aria-current="page" <?php endif; ?>
                                       <?php if($item['target']): ?> target="_blank" rel="noopener" <?php endif; ?>
                                       <?php if($item["en"] ?? null): ?> data-i18n="menu<?php echo e($i); ?>" data-i18n-en="<?php echo e($item["en"]); ?>" <?php endif; ?>><?php echo e($item['label']); ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <form class="site-search" action="<?php echo e(route('courses.index')); ?>" method="get" role="search">
                        <input class="site-search__input" type="search" name="q" value="<?php echo e(request()->routeIs('courses.index') ? request('q') : ''); ?>" placeholder="খুঁজুন" aria-label="খুঁজুন" data-i18n-label="search" required>
                        <button class="site-search__button" type="submit" aria-label="খুঁজুন" data-i18n-label="search">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        </button>
                    </form>
                    <div class="main-navigation__buttons d-flex align-items-center">
                        <a class="cart-link wish-link" href="<?php echo e(route('wishlist')); ?>" aria-label="উইশলিস্ট" title="উইশলিস্ট">
                            <i class="fa-regular fa-heart" aria-hidden="true"></i>
                            <span class="cart-count" data-wish-count hidden>0</span>
                        </a>
                        <a class="cart-link" href="<?php echo e(route('cart')); ?>" aria-label="কার্ট" data-i18n-label="cart">
                            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                            <span class="cart-count" data-cart-count hidden>0</span>
                        </a>
                        <?php if($student): ?>
                            <a class="login-button" href="<?php echo e(route('customer.dashboard')); ?>"><i class="fa-solid fa-circle-user" aria-hidden="true"></i><span data-i18n="myCourses">আমার কোর্স</span></a>
                        <?php else: ?>
                            <a class="login-button" href="<?php echo e(route('customer.login')); ?>" data-i18n="login">লগইন</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/partials/header.blade.php ENDPATH**/ ?>