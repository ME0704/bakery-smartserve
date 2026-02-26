<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('purchases' , function (Blueprint $table) {
                $table->decimal('subtotal' , 20 , 6)->change();
                $table->decimal('total' , 20 , 6)->change();
                $table->decimal('balance' , 20 , 6)->change();
            });
        }

        public function down() : void
        {
            Schema::table('purchases' , function (Blueprint $table) {
                $table->decimal('subtotal' , 13 , 6)->change();
                $table->decimal('total' , 13 , 6)->change();
                $table->decimal('balance' , 13 , 6)->change();
            });
        }
    };
