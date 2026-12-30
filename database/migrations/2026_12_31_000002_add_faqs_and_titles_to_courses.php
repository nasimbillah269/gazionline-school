<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Course details page, editable per course in Admin → Courses:
 * faqs        = [{q, a}, ...]  (empty = the standard questions)
 * page_titles = {curriculum, learn, includes, audience, why, faq, teachers} (empty = the standard headings)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $t) {
            if (!Schema::hasColumn('courses', 'faqs')) {
                $t->json('faqs')->nullable();
            }
            if (!Schema::hasColumn('courses', 'page_titles')) {
                $t->json('page_titles')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $t) {
            $t->dropColumn(['faqs', 'page_titles']);
        });
    }
};
