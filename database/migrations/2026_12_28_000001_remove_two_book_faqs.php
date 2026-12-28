<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Takes two questions out of every book's FAQ:
 * "বইটি কি ফুল সিলেবাসের?" and "বইটিতে বোর্ড প্রশ্ন দেওয়া আছে কি?".
 * The other questions and their order stay the same.
 */
return new class extends Migration
{
    private const REMOVE = [
        'বইটি কি ফুল সিলেবাসের?',
        'বইটিতে বোর্ড প্রশ্ন দেওয়া আছে কি?',
    ];

    public function up(): void
    {
        DB::table('books')->select('id', 'faqs')->orderBy('id')->each(function ($book) {
            $faqs = json_decode((string) $book->faqs, true);
            if (!is_array($faqs)) {
                return;
            }
            $kept = array_values(array_filter($faqs, fn ($f) => !in_array(trim((string) ($f['q'] ?? '')), self::REMOVE, true)));
            if (count($kept) !== count($faqs)) {
                DB::table('books')->where('id', $book->id)->update(['faqs' => json_encode($kept, JSON_UNESCAPED_UNICODE)]);
            }
        });
    }

    public function down(): void
    {
        // The removed answers are not kept, so this cannot be undone
    }
};
