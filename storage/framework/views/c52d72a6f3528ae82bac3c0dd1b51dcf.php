<?php $__env->startSection('title'); ?><title>Payment Methods | <?php echo e(general()->title); ?> Admin</title><?php $__env->stopSection(); ?>

<?php $__env->startSection('contents'); ?>
<form method="post" action="<?php echo e(route('admin.payment-settings.save')); ?>">
    <?php echo csrf_field(); ?>
    <div class="adm-page-head">
        <div>
            <ul class="adm-crumbs"><li><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li><li>Payment Methods</li></ul>
            <h1>Manual payment methods</h1>
            <p>These account numbers and instructions are shown to students on the checkout page.</p>
        </div>
        <div class="adm-page-head__actions">
            <a href="<?php echo e(route('checkout')); ?>" target="_blank" class="adm-btn"><i class="fa-regular fa-eye"></i> View checkout</a>
            <button class="adm-btn adm-btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save settings</button>
        </div>
    </div>

    <?php echo $__env->make('admin.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="row">
        <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php ($logo = ['bkash' => ['#E2136E', 'b'], 'nagad' => ['#F15A22', 'N'], 'rocket' => ['#8C3494', 'R'], 'bank' => ['#1E40AF', null]][$m['key']] ?? ['#003080', '?']); ?>
            <div class="col-xl-4 col-lg-6">
                <div class="adm-card">
                    <div class="adm-card__head">
                        <div class="adm-cell">
                            <span class="adm-avatar" style="background: <?php echo e($logo[0]); ?>; font-size:1.05rem"><?php if($logo[1]): ?><?php echo e($logo[1]); ?><?php else: ?><i class="fa-solid fa-building-columns"></i><?php endif; ?></span>
                            <div><strong><?php echo e($m['name']); ?></strong><small><?php echo e($m['key'] === 'bank' ? 'Bank deposit / transfer' : 'Mobile banking'); ?></small></div>
                        </div>
                        <label class="adm-switch"><input type="checkbox" name="methods[<?php echo e($i); ?>][enabled]" value="1" <?php if(old("methods.$i.enabled", $m['enabled'])): echo 'checked'; endif; ?>><span class="adm-switch__ui"></span> Enabled</label>
                    </div>
                    <div class="adm-card__body">
                        <input type="hidden" name="methods[<?php echo e($i); ?>][key]" value="<?php echo e($m['key']); ?>">
                        <div class="adm-field">
                            <label class="adm-label">Display name</label>
                            <input type="text" class="adm-input" name="methods[<?php echo e($i); ?>][name]" value="<?php echo e(old("methods.$i.name", $m['name'])); ?>" required maxlength="50">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label"><?php echo e($m['key'] === 'bank' ? 'Account number' : 'Account number'); ?> <span class="req">*</span></label>
                            <input type="text" class="adm-input adm-mono" name="methods[<?php echo e($i); ?>][account]" value="<?php echo e(old("methods.$i.account", $m['account'])); ?>" required maxlength="80" placeholder="<?php echo e($m['key'] === 'bank' ? 'A/C 1234 5678 9012' : '01XXXXXXXXX'); ?>">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Account type / label</label>
                            <input type="text" class="adm-input" name="methods[<?php echo e($i); ?>][type]" value="<?php echo e(old("methods.$i.type", $m['type'])); ?>" maxlength="120" placeholder="<?php echo e($m['key'] === 'bank' ? 'Account Name: Gazi Online School' : 'Send Money (Personal) / Payment (Merchant)'); ?>">
                        </div>
                        <?php if($m['key'] === 'bank'): ?>
                            <div class="adm-field">
                                <label class="adm-label">Bank &amp; branch</label>
                                <input type="text" class="adm-input" name="methods[<?php echo e($i); ?>][details]" value="<?php echo e(old("methods.$i.details", $m['details'])); ?>" maxlength="200" placeholder="Dutch Bangla Bank, Uttara Branch">
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="methods[<?php echo e($i); ?>][details]" value="<?php echo e($m['details']); ?>">
                        <?php endif; ?>
                        <div class="adm-field mb-0">
                            <label class="adm-label">Instructions for students</label>
                            <textarea class="adm-textarea" name="methods[<?php echo e($i); ?>][steps]" rows="4" maxlength="1500"><?php echo e(old("methods.$i.steps", $m['steps'])); ?></textarea>
                            <div class="adm-hint">One step per line. Shown as a numbered list at checkout.</div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="adm-card">
        <div class="adm-card__head">
            <div class="adm-cell">
                <span class="adm-avatar" style="background:#0F766E"><i class="fa-solid fa-truck"></i></span>
                <div><strong>Book delivery charges</strong><small>Shown at checkout as "Shipping method" when the cart has books</small></div>
            </div>
        </div>
        <div class="adm-card__body">
            <?php $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $z): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="row align-items-end">
                    <input type="hidden" name="zones[<?php echo e($i); ?>][key]" value="<?php echo e($z['key']); ?>">
                    <div class="col-md-9 adm-field">
                        <label class="adm-label">Area name</label>
                        <input type="text" class="adm-input" name="zones[<?php echo e($i); ?>][name]" value="<?php echo e(old("zones.$i.name", $z['name'])); ?>" required maxlength="200">
                    </div>
                    <div class="col-md-3 adm-field">
                        <label class="adm-label">Charge (৳)</label>
                        <input type="number" class="adm-input" name="zones[<?php echo e($i); ?>][charge]" value="<?php echo e(old("zones.$i.charge", $z['charge'] + 0)); ?>" required min="0" step="1">
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="adm-hint m-0">Checkout always offers Online Payment and Cash on Delivery. The delivery charge is added only when the cart has books.</div>
        </div>
    </div>

    <div class="adm-alert adm-alert--info">
        <i class="fa-solid fa-circle-info"></i>
        <div>Payments are not verified automatically. When a student places an order, it appears in <a href="<?php echo e(route('admin.course-orders.index')); ?>"><b>Orders</b></a> as <b>Pending</b> with the sender number and transaction ID so your team can check and confirm it.</div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/admin/course-orders/payment-settings.blade.php ENDPATH**/ ?>