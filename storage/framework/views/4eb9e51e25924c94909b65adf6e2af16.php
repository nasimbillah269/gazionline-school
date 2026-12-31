<?php $__env->startSection('title'); ?><title>SMS Setting | <?php echo e(general()->title); ?> Admin</title><?php $__env->stopSection(); ?>

<?php $__env->startSection('contents'); ?>
<div class="adm-page-head">
    <div>
        <ul class="adm-crumbs"><li><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li><li>SMS Setting</li></ul>
        <h1>SMS Setting</h1>
        <p>SMS to the customer after an order, through bulksmsbd.net: one message for a course or class, one for a book.</p>
    </div>
    <div class="adm-page-head__actions">
        <a href="<?php echo e(route('admin.sms-settings', ['balance' => 1])); ?>" class="adm-btn"><i class="fa-solid fa-wallet"></i> Check balance</a>
    </div>
</div>

<?php echo $__env->make('admin.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if($askedBalance): ?>
    <div class="adm-alert <?php echo e($balance !== null ? 'adm-alert--success' : 'adm-alert--danger'); ?> mb-3">
        <i class="fa-solid fa-wallet"></i>
        <div><?php echo $balance !== null ? 'SMS balance: <strong>' . e($balance) . '</strong>' : 'Balance could not be read. Check the API key (and that this server\'s IP is allowed at bulksmsbd.net).'; ?></div>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-xl-7">
        <form method="post" action="<?php echo e(route('admin.sms-settings.save')); ?>" class="adm-card">
            <?php echo csrf_field(); ?>
            <div class="adm-card__head">
                <h3 class="adm-card__title"><i class="fa-regular fa-comment-dots"></i> Gateway &amp; messages</h3>
                <label class="adm-switch"><input type="checkbox" name="enabled" value="1" <?php if(old('enabled', $sms['enabled'])): echo 'checked'; endif; ?>><span class="adm-switch__ui"></span> SMS on</label>
            </div>
            <div class="adm-card__body">
                <div class="row">
                    <div class="col-md-7 adm-field">
                        <label class="adm-label" for="smsKey">API key</label>
                        <input type="password" class="adm-input" id="smsKey" name="api_key" value="" autocomplete="new-password" maxlength="200"
                               placeholder="<?php echo e($sms['api_key'] !== '' ? 'Saved: ••••••' . e(mb_substr($sms['api_key'], -4)) . ' (leave empty to keep it)' : 'Paste the API key from bulksmsbd.net'); ?>">
                        <?php if($sms['api_key'] !== ''): ?>
                            <label class="adm-check mt-2"><input type="checkbox" name="remove_key" value="1"> <span>Remove the saved key</span></label>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5 adm-field">
                        <label class="adm-label" for="smsSender">Sender ID <span class="req">*</span></label>
                        <input type="text" class="adm-input" id="smsSender" name="sender_id" value="<?php echo e(old('sender_id', $sms['sender_id'])); ?>" required maxlength="30">
                    </div>
                </div>

                <div class="adm-field">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="adm-label mb-0" for="smsCourse">Course / class order</label>
                        <label class="adm-switch"><input type="checkbox" name="course_on" value="1" <?php if(old('course_on', $sms['course_on'])): echo 'checked'; endif; ?>><span class="adm-switch__ui"></span> Send</label>
                    </div>
                    <textarea class="adm-textarea" id="smsCourse" name="course_message" rows="3" maxlength="1000" data-sms-count><?php echo e(old('course_message', $sms['course_message'])); ?></textarea>
                    <div class="adm-hint" data-sms-count-for="smsCourse"></div>
                </div>

                <div class="adm-field">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="adm-label mb-0" for="smsBook">Book order</label>
                        <label class="adm-switch"><input type="checkbox" name="book_on" value="1" <?php if(old('book_on', $sms['book_on'])): echo 'checked'; endif; ?>><span class="adm-switch__ui"></span> Send</label>
                    </div>
                    <textarea class="adm-textarea" id="smsBook" name="book_message" rows="3" maxlength="1000" data-sms-count><?php echo e(old('book_message', $sms['book_message'])); ?></textarea>
                    <div class="adm-hint" data-sms-count-for="smsBook"></div>
                </div>

                <div class="adm-hint mb-3">
                    Sent to the mobile number of the order as soon as it is placed. An order with a course and a book gets both messages.
                    <code>{name}</code> = customer's name, <code>{invoice}</code> = order number.
                </div>
                <button class="adm-btn adm-btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
            </div>
        </form>
    </div>

    <div class="col-xl-5">
        <form method="post" action="<?php echo e(route('admin.sms-settings.test')); ?>" class="adm-card">
            <?php echo csrf_field(); ?>
            <div class="adm-card__head"><h3 class="adm-card__title"><i class="fa-solid fa-paper-plane"></i> Send a test SMS</h3></div>
            <div class="adm-card__body">
                <div class="adm-field">
                    <label class="adm-label" for="smsTestNo">Mobile number</label>
                    <input type="tel" class="adm-input" id="smsTestNo" name="test_number" value="<?php echo e(old('test_number')); ?>" placeholder="01XXXXXXXXX" required>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="smsTestMsg">Message</label>
                    <textarea class="adm-textarea" id="smsTestMsg" name="test_message" rows="3" maxlength="1000" required><?php echo e(old('test_message', 'Test SMS from Gazi Online School')); ?></textarea>
                </div>
                <div class="adm-hint mb-3">Uses the saved API key and Sender ID (save first). Sent even when "SMS on" is off.</div>
                <button class="adm-btn"><i class="fa-solid fa-paper-plane"></i> Send test</button>
            </div>
        </form>
    </div>
</div>

<div class="adm-card">
    <div class="adm-card__head">
        <h3 class="adm-card__title"><i class="fa-solid fa-list"></i> SMS log</h3>
        <span class="text-muted small">Sent: <?php echo e($counts['sent'] ?? 0); ?> &middot; Failed: <?php echo e($counts['failed'] ?? 0); ?></span>
    </div>
    <div class="adm-card__body p-0">
        <?php if($logs->isEmpty()): ?>
            <p class="text-muted text-center py-4 mb-0">No SMS sent yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="adm-table">
                    <thead><tr><th>Time</th><th>Number</th><th>Type</th><th>Message</th><th>Status</th><th>Gateway answer</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-nowrap"><?php echo e(\Illuminate\Support\Carbon::parse($log->created_at)->format('d M Y, h:i A')); ?></td>
                                <td class="text-nowrap">
                                    <?php echo e($log->number); ?>

                                    <?php if($log->order_id): ?><br><a class="small" href="<?php echo e(route('admin.course-orders.show', $log->order_id)); ?>">Order #<?php echo e($log->order_id); ?></a><?php endif; ?>
                                </td>
                                <td><span class="adm-badge adm-badge--plain"><?php echo e(ucfirst($log->kind)); ?></span></td>
                                <td style="min-width:240px"><?php echo e(\Illuminate\Support\Str::limit($log->message, 120)); ?></td>
                                <td><span class="adm-badge adm-badge--<?php echo e($log->status === 'sent' ? 'success' : 'danger'); ?>"><?php echo e($log->status === 'sent' ? 'Sent' : 'Failed'); ?></span></td>
                                <td class="small text-muted"><?php echo e($log->response); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php if($logs->hasPages()): ?><div class="mt-3"><?php echo e($logs->links('pagination::bootstrap-4')); ?></div><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script>
// Characters and SMS parts (160 per part in English, 70 with Bangla)
document.querySelectorAll('[data-sms-count]').forEach(function (box) {
    var out = document.querySelector('[data-sms-count-for="' + box.id + '"]');
    var show = function () {
        var text = box.value, unicode = /[^\x00-\x7F]/.test(text);
        var single = unicode ? 70 : 160, multi = unicode ? 67 : 153;
        var parts = text.length <= single ? (text.length ? 1 : 0) : Math.ceil(text.length / multi);
        out.textContent = text.length + ' characters, ' + parts + ' SMS' + (unicode ? ' (Bangla / Unicode)' : '');
    };
    box.addEventListener('input', show);
    show();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/admin/setting/sms-gateway.blade.php ENDPATH**/ ?>