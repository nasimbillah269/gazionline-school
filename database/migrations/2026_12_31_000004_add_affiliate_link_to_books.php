<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Affiliate link of a book (Admin → Store). With a link, "বইটি কিনুন" opens that shop;
 * without one, the book is ordered on this site as before.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('books', 'affiliate_link')) {
            Schema::table('books', function (Blueprint $t) {
                $t->string('affiliate_link', 1000)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $t) {
            $t->dropColumn('affiliate_link');
        });
    }
};
