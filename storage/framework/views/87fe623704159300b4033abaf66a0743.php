
<?php ($bookMoney = fn ($n) => '৳' . en2bnNumber(number_format((float) $n))); ?>
<a class="subject-card book-card subject-card--<?php echo e(['english', 'math', 'science', 'bangla', 'ict', 'general-knowledge'][$i % 6]); ?>" href="<?php echo e($book->url()); ?>" title="<?php echo e($book->title); ?>">
    <span class="subject-card__cover">
        <?php if($book->discountPercent()): ?>
            <span class="book-card__off"><?php echo e(en2bnNumber($book->discountPercent())); ?>% ছাড়</span>
        <?php endif; ?>
        <?php if($book->imageUrl()): ?>
            <img src="<?php echo e($book->imageUrl()); ?>" alt="<?php echo e($book->title); ?>" width="600" height="600" loading="lazy" decoding="async">
        <?php else: ?>
            <i class="fa-solid fa-book" aria-hidden="true"></i>
        <?php endif; ?>
    </span>
    <span class="subject-card__name">
        <?php echo e($book->title); ?>

        <span class="book-card__price">
            <strong><?php echo e($bookMoney($book->price)); ?></strong>
            <?php if($book->old_price > $book->price): ?><del><?php echo e($bookMoney($book->old_price)); ?></del><?php endif; ?>
        </span>
    </span>
</a>
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/partials/book-card.blade.php ENDPATH**/ ?>