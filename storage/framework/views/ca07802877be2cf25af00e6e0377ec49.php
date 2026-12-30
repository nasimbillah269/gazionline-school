
<?php
    $bnd      = fn ($n) => \App\Support\GosText::banglaDigits($n);
    $money    = fn ($n) => '৳' . \App\Support\GosText::banglaDigits(number_format((float) $n));
    $statusBn = ['pending' => 'যাচাই চলছে', 'confirmed' => 'নিশ্চিত', 'hold' => 'হোল্ডে আছে', 'cancelled' => 'বাতিল'];
    $methodBn = ['bkash' => 'বিকাশ', 'nagad' => 'নগদ', 'rocket' => 'রকেট', 'bank' => 'ব্যাংক', 'cod' => 'ক্যাশ অন ডেলিভারি'];
?>
<?php if($list->isEmpty()): ?>
    <p class="dash-empty" data-i18n="noOrders">তুমি এখনো কোনো অর্ডার করোনি।</p>
<?php else: ?>
    <div class="routine-table">
        <table>
            <thead>
                <tr><th data-i18n="thOrder">অর্ডার</th><th data-i18n="thCourses">কোর্স</th><th data-i18n="thTotal">মোট</th><th data-i18n="thStatus">অবস্থা</th></tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><strong>#<?php echo e($order->invoice); ?></strong><small><?php echo e($bnd($order->created_at->format('d/m/Y'))); ?></small></td>
                        <td><?php echo e($order->items->pluck('title')->implode(', ')); ?></td>
                        <td><strong><?php echo e($money($order->total)); ?></strong><small><?php echo e($methodBn[$order->payment_method] ?? $order->methodName()); ?></small></td>
                        <td><span class="dash-status dash-status--<?php echo e($order->status); ?>"><?php echo e($statusBn[$order->status] ?? $order->status); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/account/_orders-table.blade.php ENDPATH**/ ?>