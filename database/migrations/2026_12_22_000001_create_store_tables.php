<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Book store (Admin → Store): books grouped by category on one page, ordered through the same cart / checkout as courses. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 150);
            $t->string('slug', 180)->unique();           // anchor on the store page (#english)
            $t->integer('sort')->default(0);
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained('store_categories')->nullOnDelete();
            $t->string('title', 220);
            $t->string('slug', 250)->unique();
            $t->string('author', 150)->nullable();
            $t->string('publisher', 150)->nullable();
            $t->string('edition', 80)->nullable();
            $t->unsignedInteger('pages')->nullable();
            $t->string('language', 50)->default('বাংলা');
            $t->text('short_description')->nullable();
            $t->longText('description')->nullable();
            $t->json('features')->nullable();            // "বইটির অনন্য বৈশিষ্ট্য": list of lines
            $t->json('faqs')->nullable();                // [{q, a}, ...]
            $t->string('image')->nullable();
            $t->decimal('price', 10, 2)->default(0);
            $t->decimal('old_price', 10, 2)->default(0);
            $t->enum('status', ['active', 'draft'])->default('active');
            $t->integer('sort')->default(0);
            $t->timestamps();
            $t->index(['status', 'sort']);
        });

        Schema::table('course_order_items', function (Blueprint $t) {
            $t->foreignId('book_id')->nullable()->after('course_id')->constrained('books')->nullOnDelete();
        });

        Schema::table('course_orders', function (Blueprint $t) {
            $t->text('address')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('course_orders', function (Blueprint $t) {
            $t->dropColumn('address');
        });
        Schema::table('course_order_items', function (Blueprint $t) {
            $t->dropConstrainedForeignId('book_id');
        });
        Schema::dropIfExists('books');
        Schema::dropIfExists('store_categories');
    }
};
