<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Ads on the home page (Admin → Website → Home Ads), stored as one JSON value
    public function up(): void
    {
        Schema::table('generals', function (Blueprint $t) {
            $t->longText('home_ads')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('generals', function (Blueprint $t) {
            $t->dropColumn('home_ads');
        });
    }
};
