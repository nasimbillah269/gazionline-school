<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sell one class (lesson) on its own: its own price, regular price and image,
 * and an order line that points to the class bought.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_lessons', function (Blueprint $t) {
            $t->decimal('price', 10, 2)->nullable()->after('is_preview');      // empty / 0 = not sold on its own
            $t->decimal('old_price', 10, 2)->nullable()->after('price');
            $t->string('image', 255)->nullable()->after('old_price');           // empty = the course image
        });

        Schema::table('course_order_items', function (Blueprint $t) {
            $t->foreignId('lesson_id')->nullable()->after('book_id')->constrained('course_lessons')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('course_order_items', function (Blueprint $t) {
            $t->dropConstrainedForeignId('lesson_id');
        });
        Schema::table('course_lessons', function (Blueprint $t) {
            $t->dropColumn(['price', 'old_price', 'image']);
        });
    }
};
