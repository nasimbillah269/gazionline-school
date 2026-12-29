<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Ad banner above the footer (Admin → Website → Footer Ad), stored as one JSON value
    public function up(): void
    {
        Schema::table('generals', function (Blueprint $t) {
            $t->longText('footer_ad')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('generals', function (Blueprint $t) {
            $t->dropColumn('footer_ad');
        });
    }
};
