<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('orders' , function (Blueprint $table) {
                $table->decimal('subtotal' , 20 , 2)->change();
                $table->decimal('total' , 20 , 2)->change();
                $table->decimal('paid' , 20 , 2)->change();
            });
        }

        public function down() : void
        {
            Schema::table('orders' , function (Blueprint $table) {
                $table->decimal('subtotal' , 13 , 2)->change();
                $table->decimal('total' , 13 , 2)->change();
                $table->decimal('paid' , 13 , 2)->change();
            });
        }
    };
