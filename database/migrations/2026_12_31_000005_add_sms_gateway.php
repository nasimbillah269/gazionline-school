<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SMS to customers after an order (bulksmsbd.net), set up in Admin → SMS Setting:
 * generals.sms_gateway = {enabled, api_key, sender_id, course_on, book_on, course_message, book_message}
 * sms_logs             = every SMS sent, with the gateway's answer
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('generals', 'sms_gateway')) {
            Schema::table('generals', function (Blueprint $t) {
                $t->text('sms_gateway')->nullable();
            });
        }

        if (!Schema::hasTable('sms_logs')) {
            Schema::create('sms_logs', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('order_id')->nullable()->index();
                $t->string('kind', 20)->default('other');      // course, book, test
                $t->string('number', 20);
                $t->text('message');
                $t->string('status', 20);                       // sent, failed
                $t->string('response', 500)->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
        Schema::table('generals', function (Blueprint $t) {
            $t->dropColumn('sms_gateway');
        });
    }
};
