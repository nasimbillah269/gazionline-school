<?php
    use App\Support\Storefront;
    use App\Models\CourseOrder;
    $site = Storefront::site();
    $wa = preg_replace('/^0/', '880', preg_replace('/\D/', '', $site['phone']));
    $confirmed = $order->status === 'confirmed';
    $cancelled = $order->status === 'cancelled';
    $cod = $order->isCod();
    $waText = rawurlencode('Hello ' . $site['name'] . ', I placed order #' . $order->invoice . ' (' . Storefront::money($order->total) . ' via ' . $order->methodName() . ').' . ($cod ? '' : ' Please verify my payment.'));
?>

<?php $__env->startSection('title', 'Order #' . $order->invoice . ' | ' . $site['name']); ?>
<?php $__env->startSection('body_class', 'page-success'); ?>
<?php $__env->startPush('css'); ?><meta name="robots" content="noindex, nofollow"><?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => [['label' => 'অর্ডার কনফার্মেশন', 'en' => 'Order confirmation']],'title' => 'অর্ডার কনফার্মেশন','titleEn' => 'Order confirmation','text' => 'অর্ডার নম্বর #' . $order->invoice,'textEn' => 'Order number #' . $order->invoice]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'অর্ডার কনফার্মেশন', 'en' => 'Order confirmation']]),'title' => 'অর্ডার কনফার্মেশন','title-en' => 'Order confirmation','text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('অর্ডার নম্বর #' . $order->invoice),'text-en' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Order number #' . $order->invoice)]); ?>
    <?php echo $__env->make('frontend.partials.checkout-steps', ['step' => 3], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
        
        <div class="success-hero <?php echo e($confirmed ? 'is-confirmed' : ''); ?> <?php echo e($cancelled ? 'is-cancelled' : ''); ?>">
            <div class="success-hero__icon"><i class="bi <?php echo e($cancelled ? 'bi-x-lg' : 'bi-check-lg'); ?>"></i></div>
            <div class="success-hero__text">
                <?php if($cancelled): ?>
                    <h2>This order was cancelled</h2>
                    <p>Please contact us if you think this is a mistake.</p>
                <?php elseif($confirmed): ?>
                    <h2>You're enrolled, <?php echo e(\Illuminate\Support\Str::before($order->name, ' ') ?: $order->name); ?>! 🎉</h2>
                    <p>Your payment has been verified. Our team will share your course access on <strong><?php echo e($order->mobile); ?></strong>.</p>
                <?php else: ?>
                    <h2>Thank you, <?php echo e(\Illuminate\Support\Str::before($order->name, ' ') ?: $order->name); ?>! Your order is placed.</h2>
                    <p>We've received your order. Our team will verify your payment and contact you on <strong><?php echo e($order->mobile); ?></strong> with course access, usually within a few hours.</p>
                <?php endif; ?>
            </div>
            <div class="success-hero__id">
                <small>Order number</small>
                <strong>#<?php echo e($order->invoice); ?></strong>
                <button type="button" class="copy-btn" data-copy="<?php echo e($order->invoice); ?>"><i class="bi bi-copy"></i> Copy</button>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                
                <div class="panel mb-4">
                    <h2 class="panel__title mb-4">Order status</h2>
                    <ol class="track">
                        <li class="is-done">
                            <span class="track__dot"><i class="bi bi-check-lg"></i></span>
                            <div><strong>Order placed</strong><small><?php echo e($order->created_at->format('d M Y, h:i A')); ?></small></div>
                        </li>
                        <li class="<?php echo e($order->payment_status === 'verified' ? 'is-done' : ($cancelled ? '' : 'is-current')); ?>">
                            <span class="track__dot"><?php if($order->payment_status === 'verified'): ?><i class="bi bi-check-lg"></i><?php else: ?><i class="bi bi-hourglass-split"></i><?php endif; ?></span>
                            <div><strong><?php echo e($cod ? 'Payment' : 'Payment verification'); ?></strong><small><?php echo e($order->payment_status === 'verified' ? 'Verified' . ($order->verified_at ? ' on ' . $order->verified_at->format('d M Y') : '') : ($cod ? 'Pay ' . Storefront::money($order->total) . ' when the books arrive' : 'Our team is checking your ' . $order->methodName() . ' payment')); ?></small></div>
                        </li>
                        <li class="<?php echo e($confirmed ? 'is-done' : ''); ?>">
                            <span class="track__dot"><?php if($confirmed): ?><i class="bi bi-check-lg"></i><?php else: ?><i class="bi bi-mortarboard"></i><?php endif; ?></span>
                            <div><strong>Course access</strong><small><?php echo e($confirmed ? 'Enrolled' : 'Shared by our team after verification'); ?></small></div>
                        </li>
                    </ol>
                    <div class="status-row">
                        <span>Order: <b class="status-badge status-badge--<?php echo e($order->status); ?>"><?php echo e(CourseOrder::STATUSES[$order->status]); ?></b></span>
                        <span>Payment: <b class="status-badge status-badge--<?php echo e($order->payment_status); ?>"><?php echo e(CourseOrder::PAYMENT_STATUSES[$order->payment_status]); ?></b></span>
                    </div>
                </div>

                
                <div class="panel mb-4">
                    <div class="panel__head mb-2">
                        <h2 class="panel__title">Items in this order</h2>
                        <span class="text-muted small"><?php echo e($order->items->count()); ?> <?php echo e(\Illuminate\Support\Str::plural('item', $order->items->count())); ?></span>
                    </div>
                    <ul class="cart-list">
                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php ($c = $item->course); ?>
                            <?php if($item->isBook()): ?>
                                <?php ($b = $item->book); ?>
                                <li class="cart-item">
                                    <span class="course-thumb cart-item__thumb <?php echo e($b && $b->imageUrl() ? 'course-thumb--img' : ''); ?>">
                                        <?php if($b && $b->imageUrl()): ?><img src="<?php echo e($b->imageUrl()); ?>" alt="" decoding="async" class="is-loaded"><?php else: ?><i class="bi bi-book course-thumb__icon"></i><?php endif; ?>
                                    </span>
                                    <div class="cart-item__info">
                                        <h3><?php echo e($item->title); ?></h3>
                                        <p>বই</p>
                                    </div>
                                    <div class="cart-item__side">
                                        <div class="price">
                                            <span class="price__now"><?php echo e(Storefront::money($item->price)); ?></span>
                                            <?php if($item->old_price > $item->price): ?><span class="price__old"><?php echo e(Storefront::money($item->old_price)); ?></span><?php endif; ?>
                                        </div>
                                    </div>
                                </li>
                                <?php continue; ?>
                            <?php endif; ?>
                            <?php if($item->isLesson()): ?>
                                <?php ($ls = $item->lesson); ?>
                                <?php ($lsImg = $ls ? $ls->imageUrl($ls->course) : null); ?>
                                <li class="cart-item">
                                    <span class="course-thumb cart-item__thumb <?php echo e($lsImg ? 'course-thumb--img' : ''); ?>">
                                        <?php if($lsImg): ?><img src="<?php echo e($lsImg); ?>" alt="" decoding="async" class="is-loaded"><?php else: ?><i class="bi bi-play-circle course-thumb__icon"></i><?php endif; ?>
                                    </span>
                                    <div class="cart-item__info">
                                        <h3><?php echo e($item->title); ?></h3>
                                        <p>ক্লাস</p>
                                    </div>
                                    <div class="cart-item__side">
                                        <div class="price">
                                            <span class="price__now"><?php echo e(Storefront::money($item->price)); ?></span>
                                            <?php if($item->old_price > $item->price): ?><span class="price__old"><?php echo e(Storefront::money($item->old_price)); ?></span><?php endif; ?>
                                        </div>
                                    </div>
                                </li>
                                <?php continue; ?>
                            <?php endif; ?>
                            <li class="cart-item">
                                <a href="<?php echo e($c ? $c->url() : '#'); ?>" class="course-thumb cart-item__thumb <?php echo e($c && $c->thumbnailUrl() ? 'course-thumb--img' : ''); ?>">
                                    <?php if($c && $c->thumbnailUrl()): ?><img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" data-src="<?php echo e($c->thumbnailUrl()); ?>" alt="" class="lazy" decoding="async"><?php else: ?><i class="bi <?php echo e($c ? $c->icon() : 'bi-journal'); ?> course-thumb__icon"></i><?php endif; ?>
                                </a>
                                <div class="cart-item__info">
                                    <h3><?php if($c): ?><a href="<?php echo e($c->url()); ?>"><?php echo e($item->title); ?></a><?php else: ?><?php echo e($item->title); ?><?php endif; ?></h3>
                                    <?php if($c && $c->category): ?><p><?php echo e($c->category->name); ?></p><?php endif; ?>
                                </div>
                                <div class="cart-item__side">
                                    <div class="price">
                                        <span class="price__now"><?php echo e(Storefront::money($item->price)); ?></span>
                                        <?php if($item->old_price > $item->price): ?><span class="price__old"><?php echo e(Storefront::money($item->old_price)); ?></span><?php endif; ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <?php if($order->address): ?>
                        <p class="mt-3 mb-0"><i class="bi bi-truck"></i> <strong>বই পাঠানো হবে:</strong> <?php echo e($order->address); ?><?php if($order->shipping_zone): ?> (<?php echo e($order->shipping_zone); ?>)<?php endif; ?></p>
                    <?php endif; ?>
                </div>

                
                <div class="panel">
                    <h2 class="panel__title mb-3">What happens next?</h2>
                    <div class="next-steps">
                        <?php if($cod): ?>
                            <div><span>1</span><p><strong>We send your books</strong>Our team packs your order and hands it to the courier.</p></div>
                        <?php else: ?>
                            <div><span>1</span><p><strong>We verify your payment</strong>Our team matches your <?php echo e($order->methodName()); ?> transaction with this order.</p></div>
                        <?php endif; ?>
                        <div><span>2</span><p><strong>We contact you</strong>You'll get a call or message on <?php echo e($order->mobile); ?><?php if($order->email): ?> and an email at <?php echo e($order->email); ?><?php endif; ?>.</p></div>
                        <div><span>3</span><p><strong>Start learning</strong>You'll receive course access and join the private support group.</p></div>
                    </div>
                    <?php if(!$order->transaction_id && !$cod): ?>
                        <div class="success-note"><i class="bi bi-info-circle"></i><span>You didn't add a transaction ID. To verify faster, send us your payment details on WhatsApp with your order number.</span></div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="col-lg-4">
                <div class="summary-card sticky-lg-top">
                    <h2 class="panel__title">Payment summary</h2>
                    <dl class="summary-lines">
                        <div><dt>Original price</dt><dd><?php echo e(Storefront::money($order->subtotal)); ?></dd></div>
                        <?php if($order->discount > 0): ?><div class="summary-lines__discount"><dt>Discount</dt><dd>-<?php echo e(Storefront::money($order->discount)); ?></dd></div><?php endif; ?>
                        <?php if($order->shipping_charge > 0): ?><div><dt>Delivery charge</dt><dd><?php echo e(Storefront::money($order->shipping_charge)); ?></dd></div><?php endif; ?>
                        <div class="summary-lines__total"><dt>Total</dt><dd><?php echo e(Storefront::money($order->total)); ?></dd></div>
                    </dl>

                    <div class="pay-receipt" style="--pm: <?php echo e($method['color'] ?? '#003080'); ?>">
                        <?php if($cod): ?>
                        <div><span>Payment</span><strong>Cash on Delivery</strong></div>
                        <div><span>Pay on delivery</span><strong><?php echo e(Storefront::money($order->total)); ?></strong></div>
                        <?php else: ?>
                        <div><span>Paid via</span><strong><?php echo e($order->methodName()); ?></strong></div>
                        <?php if($method): ?><div><span>Sent to</span><strong class="mono"><?php echo e($method['account']); ?></strong></div><?php endif; ?>
                        <div><span>Sender</span><strong class="mono"><?php echo e($order->sender_number ?: '—'); ?></strong></div>
                        <div><span>Transaction ID</span><strong class="mono"><?php echo e($order->transaction_id ?: '—'); ?></strong></div>
                        <?php endif; ?>
                    </div>

                    <dl class="summary-lines mt-3 mb-0">
                        <div><dt>Name</dt><dd><?php echo e($order->name); ?></dd></div>
                        <div><dt>Mobile</dt><dd><?php echo e($order->mobile); ?></dd></div>
                        <?php if($order->email): ?><div><dt>Email</dt><dd class="text-break"><?php echo e($order->email); ?></dd></div><?php endif; ?>
                    </dl>

                    <div class="d-grid gap-2 mt-4">
                        <?php if($site['phone']): ?>
                            <a href="https://wa.me/<?php echo e($wa); ?>?text=<?php echo e($waText); ?>" target="_blank" rel="noopener" class="btn btn-success btn-lg"><i class="bi bi-whatsapp"></i> Message us on WhatsApp</a>
                            <a href="tel:<?php echo e(Storefront::tel()); ?>" class="btn btn-outline-dark"><i class="bi bi-telephone"></i> Call <?php echo e($site['phone']); ?></a>
                        <?php endif; ?>
                        <button type="button" class="btn btn-link" onclick="window.print()"><i class="bi bi-printer"></i> Print / save this page</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="success-actions">
            <?php ($mine = $order->user_id && auth()->id() === $order->user_id); ?>
            <?php if($mine): ?>
                <a href="<?php echo e(route('customer.dashboard')); ?>" class="btn btn-primary btn-lg"><i class="bi bi-person-circle"></i> Go to My Courses</a>
            <?php endif; ?>
            <a href="<?php echo e(route('courses.index')); ?>" class="btn <?php echo e($mine ? 'btn-outline-dark' : 'btn-primary'); ?> btn-lg">Browse more courses <i class="bi bi-arrow-right"></i></a>
            <a href="<?php echo e(route('courses.free')); ?>" class="btn btn-outline-dark btn-lg"><i class="bi bi-youtube"></i> Watch free courses</a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script>
    // The order is saved: make sure the browser cart is empty
    if (window.TBDCart) { window.TBDCart.clear(); }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/order-success.blade.php ENDPATH**/ ?>