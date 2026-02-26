<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('dining_tables' , function (Blueprint $table) {
                $table->unsignedInteger('orders')->nullable()->after('size')->nullable(0);
            });
        }

        public function down() : void
        {
            Schema::table('dining_tables' , function (Blueprint $table) {
                $table->dropColumn('orders');
            });
        }
    };
