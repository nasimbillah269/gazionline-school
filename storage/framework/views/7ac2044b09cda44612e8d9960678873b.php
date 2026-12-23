

<?php $__env->startSection('title', 'Checkout | ' . \App\Support\Storefront::site()['name']); ?>
<?php $__env->startSection('body_class', 'page-checkout'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => [['label' => 'কার্ট', 'en' => 'Cart', 'url' => route('cart')], ['label' => 'চেকআউট', 'en' => 'Checkout']],'title' => 'চেকআউট','titleEn' => 'Checkout','text' => 'তোমার তথ্য দাও এবং বিকাশ, নগদ বা ব্যাংকের মাধ্যমে পেমেন্ট সম্পন্ন করো।','textEn' => 'Enter your details and pay with bKash, Nagad or bank.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'কার্ট', 'en' => 'Cart', 'url' => route('cart')], ['label' => 'চেকআউট', 'en' => 'Checkout']]),'title' => 'চেকআউট','title-en' => 'Checkout','text' => 'তোমার তথ্য দাও এবং বিকাশ, নগদ বা ব্যাংকের মাধ্যমে পেমেন্ট সম্পন্ন করো।','text-en' => 'Enter your details and pay with bKash, Nagad or bank.']); ?>
    <?php echo $__env->make('frontend.partials.checkout-steps', ['step' => 2], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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

<section class="section pt-4">
    <div class="container">
        <form class="row g-4" data-checkout-form novalidate hidden>
            <div class="col-lg-8">

                
                <div class="panel checkout-block">
                    <div class="checkout-block__head">
                        <span class="checkout-block__num">1</span>
                        <div>
                            <h2 class="panel__title">Your information</h2>
                            <?php if($customer): ?>
                                <p>Logged in as <strong><?php echo e($customer->name); ?></strong>. This course will be added to <a href="<?php echo e(route('customer.dashboard')); ?>">My Courses</a>.</p>
                            <?php else: ?>
                                <p data-account-only>We'll create your student account with these details so you can open your courses anytime. Already have an account? <a href="<?php echo e(route('customer.login')); ?>?redirect=checkout">Log in</a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="ckName">Full name <span class="req">*</span></label>
                            <div class="input-icon"><i class="bi bi-person"></i>
                                <input type="text" class="form-control" id="ckName" name="name" value="<?php echo e($customer->name ?? ''); ?>" placeholder="e.g. Mahmudul Islam" required maxlength="100" autocomplete="name">
                            </div>
                            <div class="invalid-feedback">Please enter your full name.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="ckMobile">Mobile number <span class="req">*</span></label>
                            <div class="input-icon"><i class="bi bi-phone"></i>
                                <input type="tel" class="form-control" id="ckMobile" name="mobile" value="<?php echo e($customer->mobile ?? ''); ?>" placeholder="01XXXXXXXXX" required pattern="^(\+?88)?01[3-9][0-9]{8}$" autocomplete="tel">
                            </div>
                            <div class="invalid-feedback">Enter a valid Bangladeshi mobile number (01XXXXXXXXX).</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="ckEmail">Email address <span class="req">*</span></label>
                            <div class="input-icon"><i class="bi bi-envelope"></i>
                                <input type="email" class="form-control" id="ckEmail" name="email" value="<?php echo e($customer->email ?? ''); ?>" placeholder="you@example.com" required autocomplete="email">
                            </div>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>
                        <?php if (! ($customer)): ?>
                            
                            <div class="col-md-6" data-account-only>
                                <label class="form-label" for="ckPassword">Create a password <span class="req">*</span></label>
                                <div class="input-icon"><i class="bi bi-key"></i>
                                    <input type="password" class="form-control" id="ckPassword" name="password" placeholder="At least 6 characters" required minlength="6" maxlength="100" autocomplete="new-password">
                                </div>
                                <div class="invalid-feedback">Password must be at least 6 characters.</div>
                            </div>
                            <div class="col-md-6 d-flex align-items-end" data-account-only>
                                <p class="form-text mb-2"><i class="bi bi-shield-check"></i> Log in later with your mobile number and this password to see your courses.</p>
                            </div>
                        <?php endif; ?>
                        <div class="col-12" data-address-block hidden>
                            <label class="form-label" for="ckAddress">ডেলিভারি ঠিকানা (বই পাঠানোর জন্য) <span class="req">*</span></label>
                            <div class="input-icon"><i class="bi bi-geo-alt"></i>
                                <textarea class="form-control" id="ckAddress" name="address" rows="2" placeholder="বাসা/রোড, এলাকা, থানা, জেলা" minlength="10" maxlength="500" autocomplete="street-address"></textarea>
                            </div>
                            <div class="invalid-feedback">বই পাঠানোর জন্য পূর্ণ ঠিকানা লিখুন।</div>
                        </div>
                    </div>
                </div>

                
                <div class="panel checkout-block" data-shipping-block hidden>
                    <h2 class="checkout-choice__title">Shipping method</h2>
                    <p class="checkout-choice__hint">Pick your district to see the delivery charge</p>
                    <div class="mb-3">
                        <label class="form-label" for="ckDistrict">জেলা <span class="req">*</span></label>
                        <select class="form-select" id="ckDistrict" name="district" data-district-select>
                            <option value="">জেলা নির্বাচন করুন</option>
                            <?php $__currentLoopData = \App\Support\Storefront::DISTRICTS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division => $districts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <optgroup label="<?php echo e($division); ?>">
                                    <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($district); ?>" data-zones="<?php echo e(implode(',', \App\Support\Storefront::districtZones($district))); ?>"><?php echo e($district); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </optgroup>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="invalid-feedback">আপনার জেলা নির্বাচন করুন।</div>
                    </div>
                    <div class="checkout-choices" role="radiogroup" aria-label="Shipping method" data-zone-list hidden>
                        <?php $__currentLoopData = $shippingZones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="checkout-choice" data-zone="<?php echo e($zone['key']); ?>">
                                <input type="radio" name="shipping_zone" value="<?php echo e($zone['key']); ?>" data-charge="<?php echo e($zone['charge']); ?>" data-shipping-radio>
                                <span class="checkout-choice__label"><?php echo e($zone['name']); ?></span>
                                <strong class="checkout-choice__price">৳ <?php echo e(en2bnNumber(number_format($zone['charge']))); ?></strong>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div class="panel checkout-block">
                    <h2 class="checkout-choice__title">Payment method</h2>

                    
                    <div class="checkout-choices" role="radiogroup" aria-label="Payment method">
                        <label class="checkout-choice">
                            <input type="radio" name="pay_type" value="online" data-pay-type checked>
                            <span class="checkout-choice__label">Online Payment</span>
                        </label>
                        <label class="checkout-choice">
                            <input type="radio" name="pay_type" value="cod" data-pay-type>
                            <span class="checkout-choice__label">Cash on Delivery</span>
                        </label>
                    </div>
                    <p class="checkout-choice__hint mt-2 mb-0" data-cod-note hidden><i class="bi bi-cash-coin"></i> <span data-cod-text>অর্ডার কনফার্ম হলে আমাদের টিম আপনার সাথে যোগাযোগ করবে।</span></p>

                    <div data-online-block>
                    <p class="checkout-choice__hint mt-3">Send the total amount manually, then enter your payment details below.</p>
                    <div class="pay-options" role="radiogroup" aria-label="Online payment method">
                        <?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="pay-option" style="--pm: <?php echo e($pm['color']); ?>">
                                <input type="radio" name="payment_method" value="<?php echo e($pm['key']); ?>" <?php echo e($i === 0 ? 'checked' : ''); ?> data-pay-radio>
                                <span class="pay-option__mark">
                                    <?php if($pm['key'] === 'bank'): ?><i class="bi bi-bank"></i><?php else: ?><?php echo e(mb_substr($pm['name'], 0, 1)); ?><?php endif; ?>
                                </span>
                                <span class="pay-option__text"><strong><?php echo e($pm['name']); ?></strong><small><?php echo e($pm['key'] === 'bank' ? 'Bank deposit / transfer' : 'Send Money'); ?></small></span>
                                <i class="bi bi-check-circle-fill pay-option__check"></i>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="pay-instructions" data-pay-panel="<?php echo e($pm['key']); ?>" style="--pm: <?php echo e($pm['color']); ?>" <?php if($i !== 0): ?> hidden <?php endif; ?>>
                            <div class="pay-instructions__top">
                                <div>
                                    <span class="pay-instructions__label"><?php echo e($pm['type']); ?></span>
                                    <div class="pay-instructions__account">
                                        <span><?php echo e($pm['account']); ?></span>
                                        <button type="button" class="copy-btn" data-copy="<?php echo e($pm['account']); ?>"><i class="bi bi-copy"></i> Copy</button>
                                    </div>
                                    <?php if(!empty($pm['details'])): ?><small class="d-block mt-1"><?php echo e($pm['details']); ?></small><?php endif; ?>
                                </div>
                                <div class="pay-instructions__amount">
                                    <span>Amount to send</span>
                                    <strong data-sum-total>৳0</strong>
                                </div>
                            </div>
                            <ol class="pay-steps">
                                <?php $__currentLoopData = $pm['step_list']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($s); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php ($payReq = config('school.payment_fields_required')); ?>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label" for="ckSender"><span data-sender-label>Sender number</span> <?php if($payReq): ?><span class="req">*</span><?php else: ?><span class="text-muted fw-normal">(optional)</span><?php endif; ?></label>
                            <div class="input-icon"><i class="bi bi-phone-vibrate"></i>
                                <input type="text" class="form-control" id="ckSender" name="sender_number" placeholder="Number you paid from" <?php if($payReq): ?> required <?php endif; ?> maxlength="30">
                            </div>
                            <div class="invalid-feedback">Please enter the number / account you paid from.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="ckTrx">Transaction ID <?php if($payReq): ?><span class="req">*</span><?php else: ?><span class="text-muted fw-normal">(optional)</span><?php endif; ?></label>
                            <div class="input-icon"><i class="bi bi-receipt"></i>
                                <input type="text" class="form-control text-uppercase" id="ckTrx" name="transaction_id" placeholder="e.g. 8N7A6D5E4F" <?php if($payReq): ?> required minlength="6" <?php endif; ?> maxlength="40">
                            </div>
                            <div class="invalid-feedback">Please enter the transaction ID from your payment.</div>
                        </div>
                    </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-12">
                            <label class="form-label" for="ckNote">Note <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea class="form-control" id="ckNote" name="note" rows="2" placeholder="Anything we should know about your order?" maxlength="500"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-4">
                <div class="summary-card sticky-lg-top">
                    <h2 class="panel__title">Your order</h2>
                    <ul class="mini-cart" data-checkout-items></ul>
                    <dl class="summary-lines">
                        <div><dt>Original price</dt><dd data-sum-original>৳0</dd></div>
                        <div class="summary-lines__discount"><dt>Discount</dt><dd data-sum-discount>-৳0</dd></div>
                        <div data-sum-shipping-row hidden><dt>Delivery charge</dt><dd data-sum-shipping>৳0</dd></div>
                        <div class="summary-lines__total"><dt>Total</dt><dd data-sum-total>৳0</dd></div>
                    </dl>

                    <div class="form-check terms-check">
                        <input class="form-check-input" type="checkbox" id="ckTerms" name="terms" required>
                        <label class="form-check-label" for="ckTerms">I confirm the payment details are correct and agree to the <a href="#">Terms</a> &amp; <a href="#">Refund Policy</a>.</label>
                        <div class="invalid-feedback">Please confirm to continue.</div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100" data-place-order>
                        <i class="bi bi-lock-fill"></i> Place Order
                    </button>

                    <div class="summary-info">
                        <i class="bi bi-info-circle"></i>
                        <p>After you place the order, our team will verify your payment and contact you within a few hours with course access.</p>
                    </div>
                </div>
            </div>
        </form>

        <div class="empty-state" data-checkout-empty hidden>
            <span class="empty-state__icon"><i class="bi bi-bag-x"></i></span>
            <h2>Nothing to check out</h2>
            <p>Your cart is empty. Add a course to your cart to continue.</p>
            <a href="<?php echo e(route('index')); ?>#courses" class="btn btn-primary btn-lg">Browse Courses</a>
        </div>

        <div class="cart-loading sk-wrap" data-cart-loading aria-busy="true" aria-label="Loading checkout">
            <div class="row g-4">
                <div class="col-lg-7"><div class="sk-card"><span class="sk sk-line w-50"></span><div class="sk-grid"><span class="sk sk-input"></span><span class="sk sk-input"></span><span class="sk sk-input"></span><span class="sk sk-input"></span></div><span class="sk sk-line w-25"></span><div class="sk-grid sk-grid--3"><span class="sk sk-tile"></span><span class="sk sk-tile"></span><span class="sk sk-tile"></span></div></div></div>
                <div class="col-lg-5"><div class="sk-card"><div class="sk-row"><span class="sk sk-thumb"></span><div class="sk-lines"><span class="sk sk-line w-75"></span><span class="sk sk-line w-50"></span><span class="sk sk-line w-25"></span></div></div><div class="sk-row"><span class="sk sk-thumb"></span><div class="sk-lines"><span class="sk sk-line w-75"></span><span class="sk sk-line w-50"></span><span class="sk sk-line w-25"></span></div></div><span class="sk sk-line"></span><span class="sk sk-btn"></span></div></div>
            </div>
        </div>
    </div>
</section>


<?php if($books->isNotEmpty()): ?>
    <section class="class-section checkout-books" aria-labelledby="checkout-books-title">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="checkout-books-title" data-i18n="moreBooks" data-i18n-en="More books">আরও বই</h2>
                <div class="class-section__controls">
                    <a class="class-section__see-all" href="<?php echo e(route('store')); ?>" data-i18n="seeAll">সব দেখুন</a>
                    <button class="class-section__arrow class-section__arrow--previous" type="button" aria-label="আগের বই" data-i18n-label="previous">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="class-section__arrow class-section__arrow--next" type="button" aria-label="পরের বই" data-i18n-label="next">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </header>
            <ul class="class-section__track">
                <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="class-section__slide"><?php echo $__env->make('frontend.partials.book-card', ['book' => $book, 'i' => $i], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/checkout.blade.php ENDPATH**/ ?>