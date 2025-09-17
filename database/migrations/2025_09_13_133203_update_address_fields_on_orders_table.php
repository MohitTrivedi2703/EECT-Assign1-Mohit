<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Remove the old, simple fields
            $table->dropColumn('shipping_address');
            $table->dropColumn('phone_number');

            // Add new, detailed shipping fields after 'user_id'
            $table->string('shipping_email')->after('user_id');
            $table->string('shipping_phone')->after('shipping_email');
            $table->string('shipping_first_name')->after('shipping_phone');
            $table->string('shipping_last_name')->after('shipping_first_name');
            $table->string('shipping_address_line_1')->after('shipping_last_name');
            $table->string('shipping_city')->after('shipping_address_line_1');
            $table->string('shipping_state')->after('shipping_city');
            $table->string('shipping_postal_code')->after('shipping_state');
            $table->string('shipping_country')->after('shipping_postal_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
