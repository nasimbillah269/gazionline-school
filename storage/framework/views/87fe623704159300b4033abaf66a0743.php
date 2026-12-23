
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

<?php if (! $__env->hasRenderedOnce('248c5607-341c-44c2-a735-d75de90b41fe')): $__env->markAsRenderedOnce('248c5607-341c-44c2-a735-d75de90b41fe'); ?>
    <?php $__env->startPush('css'); ?>
    <style>
        /* Book card = subject card + price; square cover plus name and price below */
        .subject-card.book-card { height: 100%; aspect-ratio: auto; color: inherit; text-decoration: none; background: #fff; }
        .book-card .subject-card__cover { aspect-ratio: 1 / 1; flex: none; }
        .book-card .subject-card__name { display: block; -webkit-line-clamp: unset; }
        .book-card__price { display: block; margin-top: 4px; }
        .book-card__price strong { color: var(--gos-orange, #d04412); font-weight: 600; }
        .book-card__price del { margin-left: 6px; color: var(--gos-text-muted, #5d6b78); font-size: .88em; }
        .book-card__off { position: absolute; top: 10px; right: 10px; z-index: 1; padding: 2px 10px; border-radius: 20px; background: var(--gos-orange, #d04412); color: #fff; font-size: .8rem; }
    </style>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/partials/book-card.blade.php ENDPATH**/ ?>