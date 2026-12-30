
<input type="text" class="adm-input adm-input--sm mb-2" name="page_titles[<?php echo e($key); ?>]" maxlength="150"
       value="<?php echo e(old('page_titles.' . $key, ($course->page_titles ?? [])[$key] ?? \App\Models\Course::PAGE_TITLES[$key])); ?>"
       placeholder="<?php echo e(\App\Models\Course::PAGE_TITLES[$key]); ?>" aria-label="Section heading">
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/admin/courses/_title-box.blade.php ENDPATH**/ ?>