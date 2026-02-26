<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('order_items' , function (Blueprint $table) {
                $table->decimal('price' , 20)->change();
                $table->decimal('discount' , 20)->change();
                $table->decimal('total_price' , 20)->change();
                $table->decimal('item_variation_total' , 20)->change();
                $table->decimal('item_extra_total' , 20)->change();
            });
        }

        public function down() : void
        {
            Schema::table('order_items' , function (Blueprint $table) {
                $table->decimal('price' , 13 , 6)->change();
                $table->decimal('discount' , 13 , 6)->change();
                $table->decimal('total_price' , 13 , 6)->change();
                $table->decimal('item_variation_total' , 13 , 6)->change();
                $table->decimal('item_extra_total' , 13 , 6)->change();
            });
        }
    };
