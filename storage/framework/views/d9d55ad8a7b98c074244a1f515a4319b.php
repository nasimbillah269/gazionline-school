<?php
    $site     = \App\Support\Storefront::site();
    $tel      = \App\Support\Storefront::tel();
    $money    = fn ($n) => '৳' . en2bnNumber(number_format((float) $n));
    $cartData = $book->cartData();
    $cover    = $book->imageUrl();

    $features = $book->features ?: [];
    $faqs     = array_values(array_filter($book->faqs ?: [], fn ($f) => trim($f['q'] ?? '') !== ''));

    // Book facts shown at the top of "বইটি সম্পর্কে" (only the ones filled in Admin)
    $facts = array_values(array_filter([
        $book->author    ? ['fa-user-pen', 'লেখক', $book->author] : null,
        $book->publisher ? ['fa-building', 'প্রকাশনী', $book->publisher] : null,
        $book->category  ? ['fa-layer-group', 'ক্যাটাগরি', $book->category->name] : null,
        $book->edition   ? ['fa-bookmark', 'সংস্করণ', $book->edition] : null,
        $book->pages     ? ['fa-file-lines', 'পৃষ্ঠা', en2bnNumber($book->pages) . ' পৃষ্ঠা'] : null,
        $book->language  ? ['fa-language', 'ভাষা', $book->language] : null,
    ]));
?>

<?php $__env->startSection('title', $book->title . ' | বুক স্টোর | ' . $site['name']); ?>
<?php $__env->startSection('meta_description', $book->short_description ?: $book->title); ?>
<?php $__env->startSection('html_lang', 'bn'); ?>
<?php $__env->startSection('body_class', 'gos-home'); ?>

<?php $__env->startPush('css'); ?>
<style>
    .book-facts { margin: 0; padding: 0; list-style: none; border: 1px solid var(--gos-border, #dde3e8); border-radius: var(--gos-radius, 6px); }
    .book-facts li { display: flex; gap: 12px; padding: 12px 16px; border-top: 1px solid var(--gos-border, #dde3e8); }
    .book-facts li:first-child { border-top: 0; }
    .book-facts i { width: 18px; margin-top: 4px; color: var(--gos-navy, #00365f); text-align: center; }
    .book-facts span { flex: 0 0 110px; color: var(--gos-text-muted, #5d6b78); }
    .book-facts strong { color: var(--gos-text, #33414e); font-weight: 500; }
    .book-facts { margin-bottom: 16px; }
    .book-accordion__text { color: var(--gos-text, #33414e); }
    .course-buy__cover img { object-fit: contain; }
    /* Delivery promises in the buy card: icon on the left, bold title, muted text */
    .book-promise { display: grid; gap: 16px; margin: 20px 0 0; padding: 0; list-style: none; }
    .book-promise li { display: flex; align-items: flex-start; gap: 14px; }
    .book-promise i { flex-shrink: 0; width: 24px; margin-top: 3px; color: var(--gos-navy, #00365f); font-size: 20px; text-align: center; }
    .book-promise__title { display: block; color: var(--gos-text, #1d2939); font-size: 16px; font-weight: 600; line-height: 1.5; }
    .book-promise__text { display: block; margin-top: 2px; color: var(--gos-text-muted, #5d6b78); font-size: 14px; line-height: 1.6; }

    /* Collapsible cards: separate rounded boxes, blue chevron on the left (as in the design) */
    .book-accordion { display: grid; gap: 16px; --bs-accordion-btn-focus-box-shadow: none; --bs-accordion-active-bg: #fff; --bs-accordion-active-color: var(--gos-navy, #00365f); }
    .book-accordion .accordion-item { overflow: hidden; border: 1px solid #e4e7ec !important; border-radius: 22px !important; background: #fff; }
    .book-accordion .accordion-button { gap: 18px; padding: 26px 30px; color: #1d2939; background: #fff; font-family: var(--gos-font); font-size: 18px; font-weight: 500; box-shadow: none; }
    .book-accordion .accordion-button::after { display: none; }
    .book-accordion__icon { flex-shrink: 0; width: 14px; color: #1a5fd0; font-size: 16px; transition: transform .2s ease; }
    .book-accordion .accordion-button:not(.collapsed) .book-accordion__icon { transform: rotate(90deg); }
    .book-accordion .accordion-body { padding: 0 30px 26px 62px; color: var(--gos-text-muted, #5d6b78); font-size: 15px; }
    .book-faq-all { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; margin-top: 16px; padding: 14px; border: 1px solid #e4e7ec; border-radius: 22px; background: #fff; color: #1d2939; font-family: var(--gos-font); font-size: 16px; font-weight: 600; cursor: pointer; transition: border-color .2s ease; }
    .book-faq-all:hover { border-color: var(--gos-navy, #00365f); }
    .book-faq-all i { font-size: 12px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('js'); ?>
<script>
    // "সকল প্রশ্ন-উত্তর": show the FAQ items after the first five
    document.querySelectorAll('[data-faq-all]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('[data-faq-more]').forEach(function (el) { el.hidden = false; });
            btn.remove();
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => array_values(array_filter([
        ['label' => 'বুক স্টোর', 'en' => 'Book Store', 'url' => route('store')],
        $book->category ? ['label' => $book->category->name, 'url' => route('store') . '#store-' . $book->category->slug] : null,
        ['label' => 'বইয়ের বিস্তারিত', 'en' => 'Book details'],
    ])),'title' => $book->title,'badge' => $book->category->name ?? null,'text' => $book->short_description ?: $book->author]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(array_values(array_filter([
        ['label' => 'বুক স্টোর', 'en' => 'Book Store', 'url' => route('store')],
        $book->category ? ['label' => $book->category->name, 'url' => route('store') . '#store-' . $book->category->slug] : null,
        ['label' => 'বইয়ের বিস্তারিত', 'en' => 'Book details'],
    ]))),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($book->title),'badge' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($book->category->name ?? null),'text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($book->short_description ?: $book->author)]); ?>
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

<div class="container">
    <div class="course-layout">

        
        <aside class="course-buy" id="book-buy">
            <div class="course-buy__card">
                <div class="course-buy__cover subject-card--english">
                    <?php if($cover): ?>
                        <img src="<?php echo e($cover); ?>" alt="<?php echo e($book->title); ?>">
                    <?php else: ?>
                        <i class="fa-solid fa-book" aria-hidden="true"></i>
                    <?php endif; ?>
                </div>
                <div class="course-buy__body">
                    <p class="course-buy__price">
                        <strong><?php echo e($money($book->price)); ?></strong>
                        <?php if($book->old_price > $book->price): ?>
                            <del><?php echo e($money($book->old_price)); ?></del>
                            <span class="course-buy__off"><?php echo e(en2bnNumber($book->discountPercent())); ?>% ছাড়</span>
                        <?php endif; ?>
                    </p>
                    <?php if($book->isAffiliate()): ?>
                        
                        <a class="gos-button course-buy__main" href="<?php echo e($book->affiliate_link); ?>" target="_blank" rel="nofollow sponsored noopener">
                            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i><span data-i18n="buyBook" data-i18n-en="Buy this book">বইটি কিনুন</span>
                        </a>
                    <?php else: ?>
                        <button class="gos-button course-buy__main" type="button" data-buy-now='<?php echo json_encode($cartData, 15, 512) ?>'>
                            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i><span data-i18n="buyBook" data-i18n-en="Buy this book">বইটি কিনুন</span>
                        </button>
                        <button class="gos-button gos-button--outline course-buy__main" type="button" data-add-to-cart='<?php echo json_encode($cartData, 15, 512) ?>' data-cart-bn data-cart-keep-label>
                            <i class="fa-solid fa-cart-plus" aria-hidden="true"></i><span>কার্টে যোগ করুন</span>
                        </button>
                    <?php endif; ?>
                    <button class="gos-button gos-button--outline course-buy__main course-buy__wish" type="button" data-wish="<?php echo e(\App\Models\Book::CART_PREFIX . $book->id); ?>" data-wish-title="<?php echo e($book->title); ?>" aria-pressed="false">
                        <i class="fa-regular fa-heart" aria-hidden="true"></i><span>উইশলিস্টে যোগ করুন</span>
                    </button>

                    
                    <?php if (! ($book->isAffiliate())): ?>
                    <ul class="book-promise">
                        <li>
                            <i class="fa-solid fa-truck" aria-hidden="true"></i>
                            <span>
                                <strong class="book-promise__title">সারাদেশে ক্যাশ অন ডেলিভারি!!</strong>
                                <span class="book-promise__text">১ টাকাও অগ্রিম ছাড়া অর্ডার করুন!!</span>
                            </span>
                        </li>
                        <li>
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            <span>
                                <strong class="book-promise__title">চেক করে নেয়ার সুবিধা!</strong>
                                <span class="book-promise__text">ডেলিভারি ম্যানের সামনে চেক করে নেয়ার সুবিধা! প্রোডাক্ট যেমন দেখেছেন সেইম না পেলে রিটার্ন করে দিতে পারবেন।</span>
                            </span>
                        </li>
                    </ul>
                    <?php endif; ?>
                </div>
                <?php if($site['phone']): ?>
                    <a class="course-buy__help" href="tel:<?php echo e($tel); ?>">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span>বই সম্পর্কে জানতে কল করুন <strong><?php echo e($site['phone']); ?></strong></span>
                    </a>
                <?php endif; ?>
            </div>
        </aside>

        
        <div class="course-main">
            <nav class="course-tabs" aria-label="Book sections" data-lenis-prevent>
                <a href="#details">বই সম্পর্কে বিস্তারিত</a>
                <?php if($faqs): ?><a href="#faq">সচরাচর জিজ্ঞাসা</a><?php endif; ?>
            </nav>

            
            <section class="course-block" id="details">
                <h2 class="course-block__title">বই সম্পর্কে বিস্তারিত</h2>
                <div class="accordion book-accordion" id="detailsAccordion">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#book-about" aria-expanded="false"><i class="fa-solid fa-chevron-right book-accordion__icon" aria-hidden="true"></i>বইটি সম্পর্কে</button>
                        </h3>
                        <div id="book-about" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                <?php if($facts): ?>
                                    <ul class="book-facts">
                                        <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><i class="fa-solid <?php echo e($icon); ?>" aria-hidden="true"></i><span><?php echo e($label); ?></span><strong><?php echo e($value); ?></strong></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                <?php endif; ?>
                                <?php if(trim(strip_tags((string) $book->description)) !== ''): ?>
                                    <div class="book-accordion__text"><?php echo clean_html($book->description); ?></div>
                                <?php elseif($book->short_description): ?>
                                    <p class="book-accordion__text mb-0"><?php echo e($book->short_description); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if($features): ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#book-features" aria-expanded="false"><i class="fa-solid fa-chevron-right book-accordion__icon" aria-hidden="true"></i>বইটির অনন্য বৈশিষ্ট্য</button>
                            </h3>
                            <div id="book-features" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <ul class="check-grid check-grid--single mb-0">
                                        <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span><?php echo e($feature); ?></span></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            
            <?php if($faqs): ?>
                <section class="course-block" id="faq">
                    <h2 class="course-block__title">সচরাচর জিজ্ঞাসা</h2>
                    <div class="accordion book-accordion" id="faqAccordion">
                        <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fi => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="accordion-item" <?php if($fi >= 5): ?> data-faq-more hidden <?php endif; ?>>
                                <h3 class="accordion-header">
                                    <button class="accordion-button <?php echo e($fi ? 'collapsed' : ''); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo e($fi); ?>" aria-expanded="<?php echo e($fi ? 'false' : 'true'); ?>"><i class="fa-solid fa-chevron-right book-accordion__icon" aria-hidden="true"></i><?php echo e($faq['q']); ?></button>
                                </h3>
                                <div id="faq-<?php echo e($fi); ?>" class="accordion-collapse collapse <?php echo e($fi ? '' : 'show'); ?>" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body"><?php echo nl2br(e($faq['a'])); ?></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php if(count($faqs) > 5): ?>
                        <button type="button" class="book-faq-all" data-faq-all>সকল প্রশ্ন-উত্তর (<?php echo e(en2bnNumber(count($faqs))); ?>) <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </div>
    </div>
</div>


<?php if($related->isNotEmpty()): ?>
    <section class="class-section" aria-labelledby="related-title">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="related-title">Buy this book too <span class="class-section__title-note">Comes on the same delivery charge</span></h2>
                <div class="class-section__controls">
                    <a class="class-section__see-all" href="<?php echo e(route('store')); ?>">সব দেখুন</a>
                    <button class="class-section__arrow class-section__arrow--previous" type="button" aria-label="আগের বই">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="class-section__arrow class-section__arrow--next" type="button" aria-label="পরের বই">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </header>
            <ul class="class-section__track">
                <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="class-section__slide"><?php echo $__env->make('frontend.partials.book-card', ['book' => $other, 'i' => 0], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/book.blade.php ENDPATH**/ ?>