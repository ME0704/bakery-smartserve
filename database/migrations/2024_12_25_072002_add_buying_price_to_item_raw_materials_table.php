<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('item_raw_materials' , function (Blueprint $table) {
                $table->bigInteger('buying_price')->default(0);
                $table->bigInteger('total')->default(0);
            });
        }

        public function down() : void
        {
            Schema::table('item_raw_materials' , function (Blueprint $table) {
                $table->dropColumn([ 'buying_price' , 'total' ]);
            });
        }
    };
