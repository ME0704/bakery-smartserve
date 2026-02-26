<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::create('royalty_benefits' , function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('royalty_package_id');
                $table->unsignedInteger('royalty_package_benefit_id');
                $table->timestamps();
            });
        }

        public function down() : void
        {
            Schema::dropIfExists('royalty_benefits');
        }
    };
