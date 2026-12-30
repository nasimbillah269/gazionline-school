<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseOrderItem extends Model
{
    protected $guarded = ['id'];

    public function order()
    {
        return $this->belongsTo(CourseOrder::class, 'order_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /** A single class bought on its own. */
    public function lesson()
    {
        return $this->belongsTo(CourseLesson::class, 'lesson_id');
    }

    public function isLesson(): bool
    {
        return $this->lesson_id !== null;
    }

    public function isBook(): bool
    {
        return $this->book_id !== null;
    }
}
