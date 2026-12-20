<?php

namespace App\Support;

/**
 * Gazi Online School design helpers shared by the home and subject pages.
 */
class GosText
{
    protected const COLORS = ['english', 'math', 'science', 'bangla', 'ict', 'general-knowledge'];

    /** English for the language switch (class and subject names are typed in Bangla in Admin). */
    protected const ENGLISH = [
        'পঞ্চম শ্রেণি' => 'Class 5', 'ষষ্ঠ শ্রেণি' => 'Class 6', 'সপ্তম শ্রেণি' => 'Class 7', 'অষ্টম শ্রেণি' => 'Class 8',
        'নবম-দশম শ্রেণি' => 'Class 9-10', 'একাদশ-দ্বাদশ শ্রেণি' => 'Class 11-12',
        'এনকেএম হাই স্কুল এবং হোমস ভর্তি (৬ষ্ঠ শ্রেণি)' => "NKM High School and Homes Admission (Class\u{00a0}6)",
        'রাজউক কলেজ ভর্তি (৬ষ্ঠ শ্রেণি)' => "RAJUK College Admission (Class\u{00a0}6)",
        'ইংরেজি' => 'English', 'ইংরেজি ১ম পত্র' => 'English 1st Paper', 'ইংরেজি ২য় পত্র' => 'English 2nd Paper',
        'গণিত' => 'Mathematics', 'বিজ্ঞান' => 'Science', 'আইসিটি' => 'ICT', 'বাংলা ২য় পত্র' => 'Bangla 2nd Paper',
        'সাধারণ জ্ঞান' => 'General Knowledge',
    ];

    public static function english(?string $bangla): ?string
    {
        return self::ENGLISH[trim((string) $bangla)] ?? null;
    }

    /** Same card colour for a subject in every class (seen around the book cover). */
    public static function subjectColor(?string $title, int $i = 0): string
    {
        $words = ['ইংরেজি' => 'english', 'English' => 'english', 'গণিত' => 'math', 'বিজ্ঞান' => 'science',
            'বাংলা' => 'bangla', 'আইসিটি' => 'ict', 'ICT' => 'ict', 'সাধারণ জ্ঞান' => 'general-knowledge'];
        foreach ($words as $word => $color) {
            if (str_starts_with((string) $title, $word)) {
                return $color;
            }
        }
        return self::COLORS[$i % count(self::COLORS)];
    }

    /** 12 → ১২ */
    public static function banglaDigits($value): string
    {
        return strtr((string) $value, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
    }
}
