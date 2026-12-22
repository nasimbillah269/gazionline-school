<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class CourseModule extends Model
{
    protected $guarded = ['id'];

    /**
     * The site does not show the word "অধ্যায়": a saved title such as
     * "অধ্যায় ১: Reading & Vocabulary" is shown (and edited in the admin) as
     * "Reading & Vocabulary". A title that is nothing but "অধ্যায় ১" is kept as it is.
     */
    protected function title(): Attribute
    {
        return Attribute::get(function ($value) {
            $clean = preg_replace('/^\s*অধ্যায়\s*[০-৯0-9]*\s*[:：\-–—.|]?\s*/u', '', (string) $value);
            return $clean !== '' ? $clean : $value;
        });
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class, 'module_id')->orderBy('sort')->orderBy('id');
    }
}
