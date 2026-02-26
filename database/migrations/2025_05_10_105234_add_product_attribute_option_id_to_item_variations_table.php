<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('item_variations', function (Blueprint $table) {
            $table->unsignedBigInteger('product_attribute_option_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->integer('order')->default(100);
        });
    }

    public function down(): void
    {
        Schema::table('item_variations', function (Blueprint $table) {
            $table->dropColumn('product_attribute_option_id');
            $table->dropColumn('parent_id');
            $table->dropColumn('order');
        });
    }
};
