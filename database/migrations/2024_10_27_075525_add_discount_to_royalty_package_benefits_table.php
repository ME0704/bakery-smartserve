<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('royalty_package_benefits' , function (Blueprint $table) {
                $table->decimal('discount')->default(0)->after('name');
            });
        }

        public function down() : void
        {
            Schema::table('royalty_package_benefits' , function (Blueprint $table) {
                $table->dropColumn('discount');
            });
        }
    };
