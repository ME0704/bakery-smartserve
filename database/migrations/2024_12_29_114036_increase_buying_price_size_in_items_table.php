<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('items' , function (Blueprint $table) {
                $table->unsignedDecimal('buying_price' , 15 , 2)->nullable()->default(0)->change();
                $table->unsignedDecimal('overall_cost' , 15 , 2)->nullable()->default(0)->change();
            });
        }

        public function down() : void
        {
            Schema::table('items' , function (Blueprint $table) {
                $table->unsignedDecimal('buying_price')->change();
                $table->unsignedDecimal('overall_cost')->change();
            });
        }
    };
