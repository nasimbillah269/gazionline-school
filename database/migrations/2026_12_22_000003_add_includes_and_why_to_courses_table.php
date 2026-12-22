<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Course details page: "এই কোর্সে যা যা থাকছে" list and "কেন এই কোর্সটি করবেন?" text
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $t) {
            $t->text('includes_points')->nullable();
            $t->text('why_text')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $t) {
            $t->dropColumn(['includes_points', 'why_text']);
        });
    }
};
