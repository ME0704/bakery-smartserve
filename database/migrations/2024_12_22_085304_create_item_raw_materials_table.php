<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::create('item_raw_materials' , function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('item_id');
                $table->unsignedInteger('ingredient_id');
                $table->timestamps();
            });
        }

        public function down() : void
        {
            Schema::dropIfExists('item_raw_materials');
        }
    };
