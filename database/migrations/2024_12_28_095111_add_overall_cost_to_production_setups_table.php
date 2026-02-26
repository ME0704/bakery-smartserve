<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('production_setups' , function (Blueprint $table) {
                $table->decimal('overall_cost' , 15 , 2)->default(0)->after('item_id');
            });
        }

        public function down() : void
        {
            Schema::table('production_setups' , function (Blueprint $table) {
                $table->dropColumn('overall_cost');
            });
        }
    };
