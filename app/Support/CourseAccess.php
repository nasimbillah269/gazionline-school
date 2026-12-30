<?php

namespace App\Support;

use App\Models\Course;
use App\Models\CourseOrder;
use App\Models\CourseOrderItem;

/**
 * What a student can watch: the whole course (bought the course) or only some
 * classes (bought on their own). Both need the order to be confirmed.
 */
class CourseAccess
{
    /** Bought the whole course (a confirmed order with the course in it). */
    public static function hasCourse(?int $userId, Course $course): bool
    {
        return $userId && CourseOrder::where('user_id', $userId)->where('status', 'confirmed')
            ->whereHas('items', fn ($q) => $q->where('course_id', $course->id))->exists();
    }

    /** Ids of the classes of this course bought on their own (confirmed orders). */
    public static function lessonIds(?int $userId, Course $course): array
    {
        if (!$userId) {
            return [];
        }
        return CourseOrderItem::whereNotNull('lesson_id')
            ->whereHas('order', fn ($q) => $q->where('user_id', $userId)->where('status', 'confirmed'))
            ->whereHas('lesson', fn ($q) => $q->where('course_id', $course->id))
            ->pluck('lesson_id')->map(fn ($id) => (int) $id)->unique()->values()->all();
    }
}
