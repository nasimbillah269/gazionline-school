<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Book orders: delivery area + charge on the order, and the delivery charges set in
    // Admin → Payment Methods. Cash on delivery is payment_method "cod".
    public function up(): void
    {
        Schema::table('course_orders', function (Blueprint $t) {
            $t->string('shipping_zone', 200)->nullable()->after('address');
            $t->decimal('shipping_charge', 10, 2)->default(0)->after('shipping_zone');
        });
        Schema::table('generals', function (Blueprint $t) {
            $t->longText('shipping_zones')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('course_orders', function (Blueprint $t) {
            $t->dropColumn(['shipping_zone', 'shipping_charge']);
        });
        Schema::table('generals', function (Blueprint $t) {
            $t->dropColumn('shipping_zones');
        });
    }
};
