<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // The site no longer uses the word "অধ্যায়": "অধ্যায়ভিত্তিক ভিডিও ক্লাস" in course subtitles becomes "ভিডিও ক্লাস"
    public function up(): void
    {
        DB::table('courses')
            ->where('subtitle', 'like', '%অধ্যায়ভিত্তিক ভিডিও ক্লাস%')
            ->update(['subtitle' => DB::raw("REPLACE(subtitle, 'অধ্যায়ভিত্তিক ভিডিও ক্লাস', 'ভিডিও ক্লাস')")]);
    }

    public function down(): void
    {
        // Not reversible: the original wording is not kept
    }
};
