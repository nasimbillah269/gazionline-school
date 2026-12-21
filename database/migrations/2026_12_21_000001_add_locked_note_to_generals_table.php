<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Notice shown above the class list on a subject page (Admin → General Setting)
    public function up(): void
    {
        Schema::table('generals', function (Blueprint $t) {
            $t->text('locked_note')->nullable();
            $t->text('locked_note_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('generals', function (Blueprint $t) {
            $t->dropColumn(['locked_note', 'locked_note_en']);
        });
    }
};
